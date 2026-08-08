import numpy as np

# Load data
images = np.load("model/images.npy")
labels = np.load("model/labels.npy")

print("Images shape:", images.shape)
print("Labels shape:", labels.shape)
print("Unique labels:", np.unique(labels))

# Check class distribution
unique, counts = np.unique(labels, return_counts=True)
print("\nClass distribution:")
for cls, count in zip(unique, counts):
    print(f"  Class {cls}: {count} images")

# Check image values
print(f"\nImage min value: {images.min()}")
print(f"Image max value: {images.max()}")
print(f"Image mean value: {images.mean():.4f}")

# Check if images are normalized correctly
if images.min() >= 0 and images.max() <= 1:
    print("\nImages are properly normalized (0-1)")
else:
    print("\nImages are NOT properly normalized")