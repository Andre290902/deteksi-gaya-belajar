import pandas as pd
import numpy as np
import pickle
from sklearn.model_selection import train_test_split, cross_val_score
from sklearn.preprocessing import LabelEncoder, StandardScaler
from sklearn.naive_bayes import GaussianNB
from sklearn.metrics import accuracy_score, classification_report, confusion_matrix, ConfusionMatrixDisplay
import matplotlib.pyplot as plt

# 1. Load Data
def load_data(filepath):
    df = pd.read_excel(filepath)
    print("\n🔍 Data Sample:")
    print(df.head())
    return df

# 2. Preprocessing
def preprocess_data(df, target_col):
    X = df.drop(columns=[target_col])
    X = X.replace(["`", "?", "-", ""], np.nan)
    X = X.apply(pd.to_numeric, errors='coerce')
    X = X.fillna(X.median())

    # Gunakan LabelEncoder default
    le = LabelEncoder()
    y = le.fit_transform(df[target_col])

    print("\n✅ Preprocessing selesai")
    print(f"Jumlah fitur: {X.shape[1]}")
    print(f"Kelas target: {le.classes_}")

    return X, y, le

# 3. Training
def train_model(X, y):
    X_train, X_test, y_train, y_test = train_test_split(
        X, y, test_size=0.2, random_state=42, stratify=y)

    scaler = StandardScaler()
    X_train = scaler.fit_transform(X_train)
    X_test = scaler.transform(X_test)

    model = GaussianNB()
    cv_scores = cross_val_score(model, X_train, y_train, cv=5)
    print(f"\n📊 Cross-Validation: {cv_scores.mean():.2f} ± {cv_scores.std():.2f}")

    model.fit(X_train, y_train)
    return model, scaler, X_test, y_test

# 4. Evaluasi
def evaluate_model(model, X_test, y_test, le):
    y_pred = model.predict(X_test)
    acc = accuracy_score(y_test, y_pred)
    print(f"\n🎯 Akurasi: {acc:.2f}")

    print("\n📋 Laporan Klasifikasi:")
    print(classification_report(y_test, y_pred, target_names=le.classes_))

    cm = confusion_matrix(y_test, y_pred)
    disp = ConfusionMatrixDisplay(confusion_matrix=cm, display_labels=le.classes_)
    disp.plot(cmap='Blues', values_format='d')
    plt.title("Confusion Matrix")
    plt.show()

# 5. Simpan Artifacts
def save_artifacts(model, scaler, le):
    artifacts = {
        'model': model,
        'scaler': scaler,
        'label_encoder': le,
        'input_features': [f"A{i}" for i in range(1,16)] + 
                          [f"K{i}" for i in range(1,16)] + 
                          [f"V{i}" for i in range(1,16)]
    }
    with open("model_artifacts.pkl", "wb") as f:
        pickle.dump(artifacts, f)
    print("\n💾 Artifacts berhasil disimpan ke model_artifacts.pkl")

# Jalankan proses trainingcd
if __name__ == "__main__":
    df = load_data("data3.xlsx")        # Ganti sesuai file Excel kamu
    target_col = df.columns[-1]         # Kolom target = kolom terakhir
    X, y, le = preprocess_data(df, target_col)
    model, scaler, X_test, y_test = train_model(X, y)
    evaluate_model(model, X_test, y_test, le)
    save_artifacts(model, scaler, le)
