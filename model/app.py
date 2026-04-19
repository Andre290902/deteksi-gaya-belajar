from flask import Flask, request, jsonify
import pickle
import numpy as np
import pandas as pd
from sklearn.metrics import accuracy_score, confusion_matrix
import traceback

app = Flask(__name__)

# Load model dan label encoder
try:
    with open("model2.pkl", "rb") as f:
        model, label_enc = pickle.load(f)
except Exception as e:
    raise RuntimeError(f"Gagal memuat model: {e}")

@app.route('/predict', methods=['POST'])
def predict():
    try:
        data = request.get_json(force=True)
        if not data:
            return jsonify({"error": "Tidak ada data JSON yang dikirim"}), 400

        fitur_urutan = [f"V{i}" for i in range(1, 16)] + \
                       [f"A{i}" for i in range(1, 16)] + \
                       [f"K{i}" for i in range(1, 16)]

        # Kasus 1: Prediksi 1 siswa
        if "jawaban" in data:
            jawaban = data["jawaban"]
            try:
                X_input = [int(jawaban.get(f, 0)) for f in fitur_urutan]
            except ValueError:
                return jsonify({"error": "Nilai fitur harus numerik (integer)"}), 400

            X_input = np.array(X_input).reshape(1, -1)
            y_pred = model.predict(X_input)
            hasil_label = label_enc.inverse_transform(y_pred)[0]

            return jsonify({"hasil": hasil_label}), 200

        # Kasus 2: Batch testing
        elif "data_testing" in data:
            df = pd.DataFrame(data["data_testing"])

            if df.empty:
                return jsonify({"error": "Data kosong"}), 400

            # Cek apakah semua fitur tersedia
            missing_cols = set(fitur_urutan) - set(df.columns)
            if missing_cols:
                return jsonify({"error": f"Kolom fitur tidak lengkap: {', '.join(missing_cols)}"}), 400

            X = df[fitur_urutan].apply(pd.to_numeric, errors='coerce').fillna(0)
            y_pred = model.predict(X)
            y_pred_label = label_enc.inverse_transform(y_pred)

            # Jika ada label 'hasil', hitung akurasi dan confusion matrix
            if 'hasil' in df.columns:
                y_true_raw = df['hasil']
                unseen_labels = set(y_true_raw.unique()) - set(label_enc.classes_)
                if unseen_labels:
                    return jsonify({"error": f"Label tidak dikenal model: {', '.join(unseen_labels)}"}), 400

                y_true = label_enc.transform(y_true_raw)
                acc = accuracy_score(y_true, y_pred)
                cm = confusion_matrix(y_true, y_pred).tolist()

                result_table = []
                for i in range(len(y_true)):
                    result_table.append({
                        "data_ke": i + 1,
                        "actual": y_true_raw.iloc[i],
                        "predicted": y_pred_label[i],
                        "status": "Benar" if y_true_raw.iloc[i] == y_pred_label[i] else "Salah"
                    })

                return jsonify({
                    "accuracy": acc,
                    "confusion_matrix": {
                        "labels": list(label_enc.classes_),
                        "matrix": cm
                    },
                    "result_table": result_table
                }), 200

            else:
                # Jika tidak ada label 'hasil', hanya kembalikan hasil prediksi
                result_table = []
                for i, pred in enumerate(y_pred_label):
                    result_table.append({
                        "data_ke": i + 1,
                        "predicted": pred
                    })

                return jsonify({
                    "result_table": result_table
                }), 200

        else:
            return jsonify({"error": "Format data tidak dikenali. Sertakan 'jawaban' atau 'data_testing'."}), 400

    except Exception as e:
        traceback.print_exc()
        return jsonify({"error": f"Terjadi kesalahan server: {str(e)}"}), 500

if __name__ == '__main__':
    app.run(debug=True)
