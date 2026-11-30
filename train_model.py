"""
Train a small text classifier for suggested barangay blotter categories.
Run: python train_model.py
The model is advisory only. Barangay personnel must review and confirm every category.
"""
import os
import joblib
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.pipeline import Pipeline
from sklearn.linear_model import LogisticRegression

APP_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH = os.path.join(APP_DIR, "blotter_model.joblib")

# Illustrative synthetic training examples only; do not use these as real incident records.
training_data = [
    ("neighbors playing loud videoke late at night", "Noise Complaint"),
    ("very loud music from nearby house", "Noise Complaint"),
    ("repeated noise disturbance during evening", "Noise Complaint"),
    ("argument about the boundary line of a lot", "Property Dispute"),
    ("disagreement over fence and land ownership", "Property Dispute"),
    ("neighbor moved a fence onto our property", "Property Dispute"),
    ("two residents had a heated verbal argument", "Verbal Conflict"),
    ("shouting and insulting words between neighbors", "Verbal Conflict"),
    ("resident reported receiving verbal threats", "Verbal Conflict"),
    ("bicycle was stolen from outside the house", "Theft / Lost Property"),
    ("wallet is missing and may have been taken", "Theft / Lost Property"),
    ("reported theft of household property", "Theft / Lost Property"),
    ("two people got into a physical fight", "Physical Altercation"),
    ("resident reported being hit during an altercation", "Physical Altercation"),
    ("physical confrontation caused an injury", "Physical Altercation"),
    ("request for assistance about a community concern", "General Concern"),
    ("resident asks for help regarding neighborhood issue", "General Concern"),
    ("general concern reported to barangay office", "General Concern"),
]

def main():
    texts, labels = zip(*training_data)
    model = Pipeline([
        ("tfidf", TfidfVectorizer(ngram_range=(1, 2), lowercase=True)),
        ("classifier", LogisticRegression(max_iter=1000, class_weight="balanced")),
    ])
    model.fit(texts, labels)
    joblib.dump(model, MODEL_PATH)
    print(f"Model trained on {len(texts)} illustrative examples.")
    print(f"Saved model to: {MODEL_PATH}")

if __name__ == "__main__":
    main()
