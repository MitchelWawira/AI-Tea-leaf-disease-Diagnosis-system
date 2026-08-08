import os
import cv2
import numpy as np
from sklearn.utils import shuffle

# PATHS

current_dir = os.path.dirname(os.path.abspath(__file__))
dataset_path = os.path.join(current_dir, "dataset")

# Image size
IMG_SIZE = 128

# Listss
images = []
labels = []

# loop through items in the dataset_path

class_names = sorted([
    folder for folder in os.listdir(dataset_path)
    if os.path.isdir(os.path.join(dataset_path, folder))
])

label_map = {
    class_name: idx
    for idx, class_name in enumerate(class_names)
}

print("Class Mapping:")
print(label_map)

print("\n.........................")
print("STARTING PREPROCESSING")
print("............................\n")

# PROCESS IMAGES
for folder_name in class_names:

    folder_path = os.path.join(dataset_path, folder_name)

    image_count = 0

    print(f"Processing: {folder_name}")

    for image_file in os.listdir(folder_path):

        # Skip hidden files
        if image_file.startswith("."):
            continue

        # Allow only image files
        if not image_file.lower().endswith(
            ('.png', '.jpg', '.jpeg', '.bmp', '.tiff', '.webp')
        ):
            continue

        image_path = os.path.join(folder_path, image_file)

        try:
            img = cv2.imread(image_path)

            if img is None:
                print(f"Skipped corrupted image: {image_file}")
                continue

            # Resize
            img = cv2.resize(img, (IMG_SIZE, IMG_SIZE))

            # Convert BGR to RGB
            img = cv2.cvtColor(img, cv2.COLOR_BGR2RGB)

            # Slight denoising
            img = cv2.GaussianBlur(img, (3, 3), 0)

            images.append(img)
            labels.append(label_map[folder_name])

            image_count += 1

        except Exception as e:
            print(f"Error reading {image_file}: {e}")

    print(f"Images loaded: {image_count}\n")

# CONVERT TO NUMPY
images = np.array(images, dtype=np.float32)
labels = np.array(labels)

# Normalize pixels
images = images / 255.0

# Shuffle dataset
images, labels = shuffle(
    images,
    labels,
    random_state=42
)

# SUMMARY

print("\n.......................")
print("PREPROCESSING COMPLETE")
print(".........................")

print(f"Total Images: {len(images)}")
print(f"Image Shape: {images.shape}")
print(f"Classes: {class_names}")

# Count images per class
print("\nImages Per Class:")

for class_name in class_names:

    class_index = label_map[class_name]

    count = np.sum(labels == class_index)

    print(f"{class_name}: {count}")

# SAVE FILES
output_dir = os.path.join(current_dir, "model")
os.makedirs(output_dir, exist_ok=True)

np.save(os.path.join(output_dir, "images.npy"), images)
np.save(os.path.join(output_dir, "labels.npy"), labels)
np.save(os.path.join(output_dir, "class_names.npy"), class_names)

print("\nSaved Files:")
print("images.npy")
print("labels.npy")
print("class_names.npy")