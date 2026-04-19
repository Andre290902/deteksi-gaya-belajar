import sys
import pandas as pd
import pickle
import json
from sklearn.metrics import accuracy_score, confusion_matrix

def main():
    try:
        # Pastikan file path dikasih via argumen
        if len(sys.argv) < 2:
            raise ValueError("Path file Excel belum diberikan.")

        file_path = sys.argv[1]

        # Load model dan label encoder
        with open("model/model2.pkl", "rb") as f:
            model, label_enc = pickle.load(f)

        # Baca file Excel
        df = pd.read_excel(file_path)

        # Cek kalau data kosong
        if df.empty:
            raise ValueError("File Excel kosong.")

        # Pastikan minimal ada 2 kolom (fitur + label)
        if df.shape[1] < 2:
            raise ValueError("File Excel minimal harus ada fitur dan label.")

        # Pisahkan fitur dan label
        X = df.iloc[:, :-1]
        y_true = df.iloc[:, -1]

        # Pastikan X numerik (kalau data sudah numerik, tidak akan berubah)
        X = X.apply(pd.to_numeric, errors="coerce").fillna(0)

        # Cek kalau ada label yang tidak dikenal model
        unseen_labels = set(y_true.unique()) - set(label_enc.classes_)
        if unseen_labels:
            raise ValueError(f"Label berikut belum dikenal model: {', '.join(unseen_labels)}")

        # Encode label
        y_encoded_true = label_enc.transform(y_true)

        # Prediksi
        y_pred = model.predict(X)
        y_pred_labels = label_enc.inverse_transform(y_pred)

        # Hitung akurasi
        acc = accuracy_score(y_encoded_true, y_pred)

        # Buat confusion matrix
        cm = confusion_matrix(y_encoded_true, y_pred)
        cm_list = cm.tolist()

        # Output hasil dalam bentuk JSON
        result = {
            "actual": y_true.tolist(),
            "predicted": y_pred_labels.tolist(),
            "accuracy": acc,
            "confusion_matrix": {
                "labels": label_enc.classes_.tolist(),
                "matrix": cm_list
            }
        }

        print(json.dumps(result, indent=2))

    except Exception as e:
        # Kalau ada error, kirim JSON error
        print(json.dumps({"error": str(e)}))

if __name__ == "__main__":
    main()
