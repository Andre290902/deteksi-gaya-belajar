from flask import Flask, request, jsonify
from flask_cors import CORS
import pickle
import pandas as pd
import numpy as np

app = Flask(__name__)
CORS(app)

# Load artifacts dari file pickle
with open("naive_bayes_model.pkl", "rb") as f:
    artifacts = pickle.load(f)

model = artifacts['model']
scaler = artifacts['scaler']
label_encoder = artifacts['label_encoder']
input_features = artifacts['input_features']


@app.route('/predict_full', methods=['POST'])
def predict_full():
    try:
        req_json = request.get_json(force=True)
        data = req_json.get('data')

        if not data:
            return jsonify({"error": "Data tidak ditemukan"}), 400

        if not all(key in data for key in input_features):
            return jsonify({"error": "Data tidak lengkap"}), 400

        df = pd.DataFrame([data], columns=input_features)
        df_scaled = scaler.transform(df)

        # Hitung prior P(Ck)
        total_data = 68
        jumlah_data_per_class = {
            'Visual': 27,
            'Auditori': 23,
            'Kinestetik': 18
        }

        class_labels = label_encoder.classes_
        prior = {label: jumlah_data_per_class[label] / total_data for label in class_labels}

        # Ambil parameter dari model
        class_count = model.class_count_  # jumlah data per kelas dari model
        theta = model.theta_  # mean per fitur per kelas
        sigma = model.sigma_  # varian per fitur per kelas

        likelihood = {}
        peh_x_phe = {}
        for i, label in enumerate(class_labels):
            mean = theta[i]
            var = sigma[i]

            # Hitung likelihood menggunakan PDF Gaussian
            prob = (
                1 / np.sqrt(2 * np.pi * var)
                * np.exp(-((df_scaled[0] - mean) ** 2) / (2 * var))
            )
            total_likelihood = np.prod(prob)
            likelihood[label] = float(total_likelihood)
            peh_x_phe[label] = prior[label] * likelihood[label]

        # Hitung P(x) = pembagi
        pembagi_phe = sum(peh_x_phe.values())

        # Hitung posterior: P(Ck|x) = PEH × PHE / pembagi
        posterior = {label: peh_x_phe[label] / pembagi_phe for label in class_labels}

        # Tentukan hasil akhir
        hasil = max(posterior, key=posterior.get)

        return jsonify({
            'hasil': hasil,
            'prior': prior,
            'likelihood': likelihood,
            'peh_x_phe': peh_x_phe,
            'pembagi_phe': pembagi_phe,
            'posterior': posterior
        })

    except Exception as e:
        return jsonify({'error': str(e)}), 500


if __name__ == '__main__':
    app.run(debug=True)
