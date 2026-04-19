import pandas as pd
import pickle
import os
from sklearn.naive_bayes import GaussianNB
from sklearn.preprocessing import LabelEncoder

# === 1. Load Dataset ===
df = pd.read_excel("dataa.xlsx")

# === 2. Definisikan Kolom Fitur (V1-V15, A1-A15, K1-K15) ===
fitur_cols = [f"V{i}" for i in range(1, 16)] + [f"A{i}" for i in range(1, 16)] + [f"K{i}" for i in range(1, 16)]

# === 3. Ambil fitur dan label ===
X = df[fitur_cols]
y = df.iloc[:, -1]  # kolom terakhir adalah label

# === 4. Encode label string ke angka ===
label_enc = LabelEncoder()
y_encoded = label_enc.fit_transform(y)

# === 5. Latih model Naive Bayes ===
model = GaussianNB()
model.fit(X, y_encoded)

# === 6. Simpan model dan label encoder ===
os.makedirs("model", exist_ok=True)
with open("model2.pkl", "wb") as f:
    pickle.dump((model, label_enc), f)

print("✅ Model berhasil dilatih dari data numerik dan disimpan ke 'model/model.pkl'")
