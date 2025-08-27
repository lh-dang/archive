from flask import Flask, request, jsonify
import joblib

app = Flask(__name__)

MODEL_PATH = "model2/model.pkl"
VEC_PATH   = "model2/vectorizer.pkl"
model = joblib.load(MODEL_PATH)
vectorizer = joblib.load(VEC_PATH)

# 0 = safe, 1 = SQLi, 2 = XSS
def predict_label(text: str) -> int:
    X = vectorizer.transform([text])
    return int(model.predict(X)[0])

@app.route("/predict", methods=["POST"])
def predict():
    data = request.get_json(force=True) or {}
    text = str(data.get("text", ""))
    label = predict_label(text)
    return jsonify({
        "ok": (label == 0),
        "label": label,                 # 0 safe, 1 sqli, 2 xss
        "message": "OK" if label == 0 else ("SQLi detected" if label == 1 else "XSS detected")
    })

if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5000, debug=True)
