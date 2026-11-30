# e-Barangay Web-Based Resident Information, Certificate Issuance and Blotter Management System

A Flask + SQLite starter web application for a barangay office. It supports resident records, certificate requests and issuance tracking, blotter recording, and role-based staff accounts. A small text-classification model suggests a blotter category; staff must verify it.

## Requirements
- Python 3.10+
- pip

## Setup
```bash
python -m venv venv
# Windows:
venv\Scripts\activate
# macOS/Linux:
source venv/bin/activate

pip install -r requirements.txt
python train_model.py
python app.py
```
Open `http://127.0.0.1:5000`.

The database `barangay.db` is created automatically on first run.

## Demo accounts
- Administrator: `admin` / `admin123`
- Staff: `staff` / `staff123`

Change the demo passwords and set a strong `SECRET_KEY` before any real deployment. Demo credentials are for local classroom testing only.

## Main modules
1. Dashboard with resident, certificate and blotter counts.
2. Resident information: add, search and list resident profiles.
3. Certificate issuance: submit requests, update status, and print issued certificates.
4. Blotter management: record incident details, suggest a category, and update case status.
5. User management: administrator can create staff or administrator accounts.

## Notes and limitations
- This is an academic prototype, not a production-ready government records system.
- Use synthetic/sample data for classroom demonstrations. Do not enter actual resident personal information without authorization and appropriate safeguards.
- The classifier is trained on a tiny synthetic dataset and is not a legal decision tool. Its category is only a suggestion for staff review.
- Add HTTPS, CSRF protection, password reset, audit logs, database backups, data retention controls, input validation, and access policies before deployment.
- The print page is a basic sample layout; confirm certificate wording and approval workflow with the barangay before official use.
