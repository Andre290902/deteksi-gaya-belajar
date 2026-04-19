from flask import Flask, request, jsonify
from sklearn.naive_bayes import GaussianNB
import numpy as np

app = Flask(__name__)

# Contoh dummy model dan data training (ganti dengan model asli kamu)
# Misal fitur 45 (V1-V15, A1-A15, K1-K15)
X_train = np.random.randint(0, 4, (100, 45))  # fitur 0-3
y_train = np.random.choice(['Visual', 'Auditori', 'Kinestetik'], 100)

model = GaussianNB()
model.fit(X_train, y_train)

@app.route('/predict_detail', methods=['POST'])
def predict_detail():
    try:
        data = request.get_json()
        # data_testing: list of dict per instance
        inputs = data.get('jawaban') or data.get('data_testing')
        if inputs is None:
            return jsonify({'error': 'Data tidak ditemukan'}), 400

        # Jika input berupa list of dict, ubah ke numpy array
        if isinstance(inputs, list):
            # urutkan key agar sesuai V1-V15, A1-A15, K1-K15
            features_order = []
            for prefix in ['V', 'A', 'K']:
                for i in range(1, 16):
                    features_order.append(f'{prefix}{i}')
            
            X = []
            for sample in inputs:
                row = [sample.get(f, 0) for f in features_order]
                X.append(row)
            X = np.array(X)

            # Prediksi label dan probabilitas
            pred = model.predict(X)
            probs = model.predict_proba(X)

            classes = model.classes_.tolist()

            # Buat hasil probabilitas per sample
            detail_probabilitas = []
            for prob_arr in probs:
                detail_probabilitas.append(dict(zip(classes, prob_arr.tolist())))

            # Kirim hasil prediksi dan detail probabilitas
            return jsonify({
                'result_table': [{'predicted': p} for p in pred],
                'detail_probabilitas': detail_probabilitas
            })
        else:
            return jsonify({'error': 'Format data salah'}), 400
    except Exception as e:
        return jsonify({'error': str(e)}), 500

if __name__ == '__main__':
    app.run(debug=True)
