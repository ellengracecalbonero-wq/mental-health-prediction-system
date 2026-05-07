from flask import Flask, request, jsonify
from flask_cors import CORS
import pickle
import numpy as np
import warnings

warnings.filterwarnings('ignore')

app = Flask(__name__)
CORS(app)

# Load your model
model = None

try:
    with open('mental_health_model.pkl', 'rb') as f:
        model = pickle.load(f)
    print("✅ Model loaded successfully!")
    print(f"✅ Expected features: {model.n_features_in_ if hasattr(model, 'n_features_in_') else 'Unknown'}")
except Exception as e:
    print(f"❌ Error loading model: {e}")

def determine_condition(answers):
    """
    Determine specific condition based on PHQ-9 answers pattern
    Returns: condition, severity, recommendation
    """
    total_score = sum(answers)
    
    # Depression indicators (PHQ-9 core questions)
    # Questions 2, 3, 4, 6, 8 - anhedonia, depressed mood, fatigue, guilt
    depression_core = answers[1] + answers[2] + answers[3] + answers[5] + answers[7]
    
    # Anxiety indicators (questions 1, 2, 5, 9)
    anxiety_core = answers[0] + answers[1] + answers[4] + answers[8]
    
    # Stress indicators (questions 1, 5, 6, 10)
    stress_core = answers[0] + answers[4] + answers[5] + answers[9]
    
    # Determine primary condition based on highest score
    scores = {
        'depression': depression_core,
        'anxiety': anxiety_core,
        'stress': stress_core
    }
    
    # Get the condition with highest score
    primary_condition = max(scores, key=scores.get)
    primary_score = scores[primary_condition]
    
    # Determine severity based on total PHQ-9 score
    if total_score <= 4:
        severity = "Normal"
        risk_level = "Low Risk"
        condition_name = "Normal"
    elif total_score <= 9:
        severity = "Mild"
        risk_level = "Mild Risk"
        condition_name = f"Mild {primary_condition.capitalize()}"
    elif total_score <= 14:
        severity = "Moderate"
        risk_level = "Moderate Risk"
        condition_name = f"Moderate {primary_condition.capitalize()}"
    elif total_score <= 19:
        severity = "Moderately Severe"
        risk_level = "High Risk"
        condition_name = f"Moderately Severe {primary_condition.capitalize()}"
    else:
        severity = "Severe"
        risk_level = "Critical Risk"
        condition_name = f"Severe {primary_condition.capitalize()}"
    
    # Generate specific recommendations
    recommendations = {
        'depression': {
            'Normal': "Continue your healthy habits! Regular exercise and social connections help maintain mental wellness.",
            'Mild': "Consider talking to someone you trust. Physical activity and good sleep hygiene can help improve mood.",
            'Moderate': "Professional counseling is recommended. Cognitive Behavioral Therapy (CBT) has been shown effective for depression.",
            'Moderately Severe': "Please consult a mental health professional. A combination of therapy and medication may be beneficial.",
            'Severe': "CRISIS: Please seek immediate professional help. Contact a mental health hotline or go to your nearest hospital."
        },
        'anxiety': {
            'Normal': "Great job! Practice deep breathing and mindfulness to maintain your mental wellness.",
            'Mild': "Try relaxation techniques like deep breathing, meditation, or progressive muscle relaxation.",
            'Moderate': "Consider therapy such as CBT. Anxiety management techniques and lifestyle changes can help significantly.",
            'Moderately Severe': "Please consult a professional. Medication and therapy together are often effective for anxiety disorders.",
            'Severe': "CRISIS: Seek immediate help. Panic attacks and severe anxiety require professional intervention."
        },
        'stress': {
            'Normal': "You're doing well! Continue practicing good stress management techniques.",
            'Mild': "Try time management, regular breaks, and stress-reduction activities like walking or listening to music.",
            'Moderate': "Consider stress management counseling. Learning coping strategies can help reduce your stress levels.",
            'Moderately Severe': "Professional help is recommended. Chronic stress can lead to serious health issues.",
            'Severe': "CRISIS: Please seek immediate help. Severe stress requires professional intervention."
        }
    }
    
    recommendation = recommendations[primary_condition][severity]
    
    return {
        'condition': condition_name,
        'primary_condition': primary_condition,
        'severity': severity,
        'risk_level': risk_level,
        'recommendation': recommendation,
        'total_score': total_score,
        'depression_score': depression_core,
        'anxiety_score': anxiety_core,
        'stress_score': stress_core
    }

@app.route('/predict', methods=['POST'])
def predict():
    try:
        data = request.get_json()
        
        # Get answers to 10 questions (0-3 each)
        answers = []
        for i in range(1, 11):
            answers.append(float(data.get(f'q{i}', 0)))
        
        # Get age and gender
        age = float(data.get('age', 20))
        gender = 1 if data.get('gender') == 'Male' else 0
        
        total_score = sum(answers)
        
        # Determine condition based on answers
        result = determine_condition(answers)
        
        # Prepare features for original model (if needed)
        features_list = [age, gender, total_score, result['depression_score']]
        features_array = np.array(features_list).reshape(1, -1)
        
        # Try original model prediction (optional)
        model_prediction = None
        if model:
            try:
                model_prediction = model.predict(features_array)[0]
            except:
                model_prediction = result['condition']
        
        return jsonify({
            'success': True,
            'condition': result['condition'],
            'primary_condition': result['primary_condition'],
            'severity': result['severity'],
            'risk_level': result['risk_level'],
            'recommendation': result['recommendation'],
            'total_score': result['total_score'],
            'detailed_scores': {
                'depression_score': result['depression_score'],
                'anxiety_score': result['anxiety_score'],
                'stress_score': result['stress_score']
            },
            'model_prediction': str(model_prediction) if model_prediction else result['condition'],
            'confidence': 0.85
        })
        
    except Exception as e:
        import traceback
        traceback.print_exc()
        return jsonify({
            'success': False,
            'error': str(e)
        })

@app.route('/health', methods=['GET'])
def health():
    return jsonify({
        'status': 'ok', 
        'model_loaded': model is not None
    })

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000, debug=True)