import sys
import os
import cv2
import numpy as np

os.environ['TF_CPP_MIN_LOG_LEVEL'] = '3'

from tensorflow.keras.models import load_model

# LOAD MODEL

model_path = r"C:\xampp\htdocs\AI_Crop_Diagnosis\model\tea_disease_model.keras"
class_path = r"C:\xampp\htdocs\AI_Crop_Diagnosis\model\class_names.npy"

model = load_model(model_path)
class_names = np.load(class_path, allow_pickle=True)

# CHECK IMAGE PATH

if len(sys.argv) < 2:
    print("Unknown|0.00")
    sys.exit()

image_path = sys.argv[1]

if not os.path.exists(image_path):
    print("Unknown|0.00")
    sys.exit()

# PREPROCESS IMAGE

IMG_SIZE = 128

img = cv2.imread(image_path)

if img is None:
    print("Unknown|0.00")
    sys.exit()

# Resize image
img = cv2.resize(img, (IMG_SIZE, IMG_SIZE))

# Convert BGR to RGB
img = cv2.cvtColor(img, cv2.COLOR_BGR2RGB)

# Normalize
img = img.astype(np.float32) / 255.0

# Add batch dimension
img = np.expand_dims(img, axis=0)

# MAKE PREDICTION
prediction = model.predict(img, verbose=0)[0]

# TEMPERATURE SCALING

temperature = 1.5  # Changed from 3.0 to 1.5

scaled = np.log(prediction + 1e-8) / temperature
scaled = np.exp(scaled)
scaled = scaled / np.sum(scaled)

prediction = scaled

# GET TOP PREDICTION

predicted_index = int(np.argmax(prediction))
confidence = float(np.max(prediction))

predicted_class = str(class_names[predicted_index])

# CONFIDENCE THRESHOLD


THRESHOLD = 0.40  # Changed from 0.70 to 0.60

if confidence < THRESHOLD:
    print("Unknown|0.00")
    sys.exit()

# CLEAN OUTPUT

confidence = round(confidence * 100, 2)

print(f"{predicted_class}|{confidence}", flush=True)