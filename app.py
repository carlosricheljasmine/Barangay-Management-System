import os
import sqlite3
from datetime import datetime
from functools import wraps
from flask import Flask, render_template, request, redirect, url_for, flash, session, abort
from werkzeug.security import generate_password_hash, check_password_hash

try:
    import joblib
except ImportError:
    joblib = None

APP_DIR = os.path.dirname(os.path.abspath(__file__))
DB_PATH = os.path.join(APP_DIR, "barangay.db")
MODEL_PATH = os.path.join(APP_DIR, "blotter_model.joblib")

app = Flask(__name__)
app.secret_key = os.environ.get("SECRET_KEY", "change-this-development-secret-key")

def db():
    conn = sqlite3.connect(DB_PATH)
    conn.row_factory = sqlite3.Row
    conn.execute("PRAGMA foreign_keys = ON")
    return conn

def init_db():
    with db() as con:
        con.executescript("""
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            password_hash TEXT NOT NULL,
            role TEXT NOT NULL CHECK(role IN ('admin','staff')),
            full_name TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS residents (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            resident_no TEXT UNIQUE NOT NULL,
            first_name TEXT NOT NULL,
            last_name TEXT NOT NULL,
            birth_date TEXT,
            sex TEXT,
            civil_status TEXT,
            address TEXT NOT NULL,
            contact_no TEXT,
            occupation TEXT,
            created_at TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS certificates (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            resident_id INTEGER NOT NULL,
            certificate_type TEXT NOT NULL,
            purpose TEXT NOT NULL,
            control_no TEXT UNIQUE NOT NULL,
            status TEXT NOT NULL DEFAULT 'Pending',
            issued_by INTEGER,
            created_at TEXT NOT NULL,
            FOREIGN KEY(resident_id) REFERENCES residents(id),
            FOREIGN KEY(issued_by) REFERENCES users(id)
        );
        CREATE TABLE IF NOT EXISTS blotter (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            incident_date TEXT NOT NULL,
            complainant TEXT NOT NULL,
            respondent TEXT NOT NULL,
            location TEXT NOT NULL,
            narrative TEXT NOT NULL,
            category TEXT NOT NULL,
            status TEXT NOT NULL DEFAULT 'Open',
            recorded_by INTEGER,
            created_at TEXT NOT NULL,
            FOREIGN KEY(recorded_by) REFERENCES users(id)
        );
        """)
        if not con.execute("SELECT id FROM users LIMIT 1").fetchone():
            con.execute("INSERT INTO users(username,password_hash,role,full_name) VALUES(?,?,?,?)",
                        ("admin", generate_password_hash("admin123"), "admin", "System Administrator"))
            con.execute("INSERT INTO users(username,password_hash,role,full_name) VALUES(?,?,?,?)",
                        ("staff", generate_password_hash("staff123"), "staff", "Barangay Staff"))

def login_required(fn):
    @wraps(fn)
    def wrapper(*args, **kwargs):
        if not session.get("user_id"):
            return redirect(url_for("login"))
        return fn(*args, **kwargs)
    return wrapper

def admin_required(fn):
    @wraps(fn)
    def wrapper(*args, **kwargs):
        if session.get("role") != "admin":
            abort(403)
        return fn(*args, **kwargs)
    return wrapper

def predict_category(text):
    if joblib and os.path.exists(MODEL_PATH):
        try:
            model = joblib.load(MODEL_PATH)
            return str(model.predict([text])[0])
        except Exception:
            pass
    t = text.lower()
    rules = [
        ("Noise Complaint", ["noise", "loud", "music", "videoke"]),
        ("Property Dispute", ["boundary", "property", "fence", "land"]),
        ("Verbal Conflict", ["argument", "shouting", "threat", "insult"]),
        ("Theft / Lost Property", ["stolen", "missing", "theft", "lost"]),
        ("Physical Altercation", ["fight", "hit", "assault", "injured"]),
    ]
    for label, words in rules:
        if any(w in t for w in words):
            return label
    return "General Concern"

@app.context_processor
def inject_globals():
    return {"current_user": session.get("full_name"), "current_role": session.get("role")}

@app.route("/")
def index():
    if not session.get("user_id"):
        return redirect(url_for("login"))
    with db() as con:
        stats = {
            "residents": con.execute("SELECT COUNT(*) FROM residents").fetchone()[0],
            "pending": con.execute("SELECT COUNT(*) FROM certificates WHERE status='Pending'").fetchone()[0],
            "issued": con.execute("SELECT COUNT(*) FROM certificates WHERE status='Issued'").fetchone()[0],
            "blotter": con.execute("SELECT COUNT(*) FROM blotter WHERE status='Open'").fetchone()[0],
        }
        recent = con.execute("SELECT * FROM blotter ORDER BY id DESC LIMIT 5").fetchall()
    return render_template("dashboard.html", stats=stats, recent=recent)

@app.route("/login", methods=["GET", "POST"])
def login():
    if request.method == "POST":
        username = request.form.get("username", "").strip()
        password = request.form.get("password", "")
        with db() as con:
            user = con.execute("SELECT * FROM users WHERE username=?", (username,)).fetchone()
        if user and check_password_hash(user["password_hash"], password):
            session.update(user_id=user["id"], username=user["username"],
                           full_name=user["full_name"], role=user["role"])
            return redirect(url_for("index"))
        flash("Invalid username or password.", "danger")
    return render_template("login.html")

@app.route("/logout")
def logout():
    session.clear()
    return redirect(url_for("login"))

@app.route("/residents")
@login_required
def residents():
    q = request.args.get("q", "").strip()
    with db() as con:
        rows = con.execute("""SELECT * FROM residents
            WHERE resident_no LIKE ? OR first_name LIKE ? OR last_name LIKE ? OR address LIKE ?
            ORDER BY last_name, first_name""", tuple([f"%{q}%"]*4)).fetchall()
    return render_template("residents.html", residents=rows, q=q)

@app.route("/residents/add", methods=["GET", "POST"])
@login_required
def add_resident():
    if request.method == "POST":
        fields = [request.form.get(k, "").strip() for k in
                  ("first_name","last_name","birth_date","sex","civil_status","address","contact_no","occupation")]
        if not fields[0] or not fields[1] or not fields[5]:
            flash("First name, last name, and address are required.", "danger")
            return render_template("resident_form.html")
        resident_no = "BR-" + datetime.now().strftime("%y%m%d%H%M%S%f")[-12:]
        try:
            with db() as con:
                con.execute("""INSERT INTO residents
                (resident_no,first_name,last_name,birth_date,sex,civil_status,address,contact_no,occupation,created_at)
                VALUES(?,?,?,?,?,?,?,?,?,?)""",
                (resident_no, *fields, datetime.now().isoformat(timespec="seconds")))
            flash(f"Resident saved. Resident No.: {resident_no}", "success")
            return redirect(url_for("residents"))
        except sqlite3.IntegrityError:
            flash("Unable to save resident record.", "danger")
    return render_template("resident_form.html")

@app.route("/certificates")
@login_required
def certificates():
    with db() as con:
        rows = con.execute("""SELECT c.*, r.first_name, r.last_name, r.resident_no
            FROM certificates c JOIN residents r ON r.id=c.resident_id ORDER BY c.id DESC""").fetchall()
    return render_template("certificates.html", certificates=rows)

@app.route("/certificates/request", methods=["GET", "POST"])
@login_required
def request_certificate():
    with db() as con:
        residents_list = con.execute("SELECT id,resident_no,first_name,last_name FROM residents ORDER BY last_name").fetchall()
    if request.method == "POST":
        resident_id = request.form.get("resident_id")
        ctype = request.form.get("certificate_type", "").strip()
        purpose = request.form.get("purpose", "").strip()
        if not resident_id or not ctype or not purpose:
            flash("Please complete all required fields.", "danger")
        else:
            control = "CERT-" + datetime.now().strftime("%Y%m%d%H%M%S%f")
            with db() as con:
                con.execute("""INSERT INTO certificates
                (resident_id,certificate_type,purpose,control_no,status,created_at)
                VALUES(?,?,?,?,?,?)""",
                (resident_id, ctype, purpose, control, "Pending", datetime.now().isoformat(timespec="seconds")))
            flash("Certificate request submitted.", "success")
            return redirect(url_for("certificates"))
    return render_template("certificate_form.html", residents=residents_list)

@app.route("/certificates/<int:cert_id>/status", methods=["POST"])
@login_required
def certificate_status(cert_id):
    status = request.form.get("status")
    if status not in ("Pending", "Issued", "Rejected"):
        abort(400)
    with db() as con:
        con.execute("UPDATE certificates SET status=?, issued_by=? WHERE id=?",
                    (status, session["user_id"] if status == "Issued" else None, cert_id))
    flash("Certificate status updated.", "success")
    return redirect(url_for("certificates"))

@app.route("/certificates/<int:cert_id>/print")
@login_required
def print_certificate(cert_id):
    with db() as con:
        cert = con.execute("""SELECT c.*, r.* FROM certificates c
            JOIN residents r ON r.id=c.resident_id WHERE c.id=?""", (cert_id,)).fetchone()
    if not cert:
        abort(404)
    if cert["status"] != "Issued":
        flash("Only issued certificates can be printed.", "warning")
        return redirect(url_for("certificates"))
    return render_template("print_certificate.html", cert=cert)

@app.route("/blotter")
@login_required
def blotter():
    with db() as con:
        rows = con.execute("SELECT * FROM blotter ORDER BY id DESC").fetchall()
    return render_template("blotter.html", records=rows)

@app.route("/blotter/add", methods=["GET", "POST"])
@login_required
def add_blotter():
    if request.method == "POST":
        incident_date = request.form.get("incident_date", "")
        complainant = request.form.get("complainant", "").strip()
        respondent = request.form.get("respondent", "").strip()
        location = request.form.get("location", "").strip()
        narrative = request.form.get("narrative", "").strip()
        if not all([incident_date, complainant, respondent, location, narrative]):
            flash("Please complete all required fields.", "danger")
        else:
            category = predict_category(" ".join([narrative, location]))
            with db() as con:
                con.execute("""INSERT INTO blotter
                (incident_date,complainant,respondent,location,narrative,category,status,recorded_by,created_at)
                VALUES(?,?,?,?,?,?,?,?,?)""",
                (incident_date, complainant, respondent, location, narrative, category,
                 "Open", session["user_id"], datetime.now().isoformat(timespec="seconds")))
            flash(f"Blotter entry saved. Suggested category: {category}", "success")
            return redirect(url_for("blotter"))
    return render_template("blotter_form.html")

@app.route("/blotter/<int:record_id>/status", methods=["POST"])
@login_required
def blotter_status(record_id):
    status = request.form.get("status")
    if status not in ("Open", "Under Review", "Resolved", "Referred"):
        abort(400)
    with db() as con:
        con.execute("UPDATE blotter SET status=? WHERE id=?", (status, record_id))
    flash("Blotter status updated.", "success")
    return redirect(url_for("blotter"))

@app.route("/users", methods=["GET", "POST"])
@login_required
@admin_required
def users():
    if request.method == "POST":
        username = request.form.get("username", "").strip()
        full_name = request.form.get("full_name", "").strip()
        password = request.form.get("password", "")
        role = request.form.get("role", "staff")
        if not username or not full_name or len(password) < 8 or role not in ("admin", "staff"):
            flash("Enter valid details. Password must be at least 8 characters.", "danger")
        else:
            try:
                with db() as con:
                    con.execute("INSERT INTO users(username,password_hash,role,full_name) VALUES(?,?,?,?)",
                                (username, generate_password_hash(password), role, full_name))
                flash("User account created.", "success")
            except sqlite3.IntegrityError:
                flash("Username already exists.", "danger")
    with db() as con:
        rows = con.execute("SELECT id,username,full_name,role FROM users ORDER BY id").fetchall()
    return render_template("users.html", users=rows)

@app.errorhandler(403)
def forbidden(_):
    return render_template("error.html", code=403, message="You do not have permission to access this page."), 403

@app.errorhandler(404)
def not_found(_):
    return render_template("error.html", code=404, message="The requested record or page was not found."), 404

if __name__ == "__main__":
    init_db()
    app.run(debug=True)
