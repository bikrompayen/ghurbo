<?php
require_once __DIR__ . '/../config/db.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$destination = ['name' => '', 'location' => '', 'description' => '', 'price' => '', 'duration' => '3 Days, 2 Nights', 'rating' => '4.5', 'image' => 'hero.jpg'];
$errors = [];
$uploadDir = __DIR__ . '/../uploads';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM destinations WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if ($found) $destination = $found;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldImage = $destination['image'];
    $destination['name']        = trim($_POST['name'] ?? '');
    $destination['location']    = trim($_POST['location'] ?? '');
    $destination['description'] = trim($_POST['description'] ?? '');
    $destination['price']       = $_POST['price'] ?? '';
    $destination['duration']    = trim($_POST['duration'] ?? '');
    $destination['rating']      = $_POST['rating'] ?? '4.5';
    $image                      = $oldImage ?: 'hero.jpg';

    if ($destination['name'] === '' || $destination['location'] === '') {
        $errors[] = 'Name and location are required.';
    }
    if (!is_numeric($destination['price']) || (float)$destination['price'] <= 0) {
        $errors[] = 'Enter a valid price.';
    }

    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['image'];
        $allowed = [
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'gif'  => 'image/gif',
            'webp' => 'image/webp',
        ];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The image could not be uploaded. Please try again.';
        } elseif (!isset($allowed[$ext])) {
            $errors[] = 'Choose a JPG, PNG, GIF, or WEBP image.';
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $errors[] = 'The image must be smaller than 5 MB.';
        } else {
            $info = @getimagesize($file['tmp_name']);
            if (!$info || $info['mime'] !== $allowed[$ext]) {
                $errors[] = 'That file is not a valid image.';
            } else {
                $newImage = bin2hex(random_bytes(12)) . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $newImage)) {
                    $image = $newImage;
                } else {
                    $errors[] = 'Could not save the image. Check the uploads folder permissions.';
                }
            }
        }
    }
    $destination['image'] = $image;

    if (empty($errors)) {
        if ($id > 0) {
            $stmt = $pdo->prepare(
                'UPDATE destinations SET name=?, location=?, description=?, price=?, duration=?, rating=?, image=? WHERE id=?'
            );
            $stmt->execute([
                $destination['name'], $destination['location'], $destination['description'],
                $destination['price'], $destination['duration'], $destination['rating'], $destination['image'], $id,
            ]);
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO destinations (name, location, description, price, duration, rating, image) VALUES (?,?,?,?,?,?,?)'
            );
            $stmt->execute([
                $destination['name'], $destination['location'], $destination['description'],
                $destination['price'], $destination['duration'], $destination['rating'], $destination['image'],
            ]);
        }
        if ($image !== $oldImage && $oldImage !== '' && $oldImage !== 'hero.jpg') {
            $oldPath = $uploadDir . '/' . basename($oldImage);
            if (is_file($oldPath)) {
                unlink($oldPath);
            }
        }
        header('Location: destinations.php?saved=1');
        exit;
    }
}

$active = 'destinations';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $id > 0 ? 'Edit' : 'Add' ?> Destination · Ghurbo Admin</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="admin-shell">
  <?php include __DIR__ . '/_sidebar.php'; ?>

  <div class="admin-main">
    <div class="admin-topbar">
      <h1><?= $id > 0 ? 'Edit destination' : 'Add destination' ?></h1>
      <a href="destinations.php" class="btn btn-dark btn-sm">&larr; Back to list</a>
    </div>

    <div class="admin-content">
      <div class="panel" style="max-width:640px;">
        <?php if (!empty($errors)): ?>
          <div class="alert alert-error"><?php foreach ($errors as $err): ?><?= h($err) ?><br><?php endforeach; ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
          <div class="field">
            <label for="name">Destination name</label>
            <input type="text" id="name" name="name" value="<?= h($destination['name']) ?>" required>
          </div>
          <div class="field">
            <label for="location">Location</label>
            <input type="text" id="location" name="location" value="<?= h($destination['location']) ?>" required>
          </div>
          <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"><?= h($destination['description']) ?></textarea>
          </div>
          <div class="field">
            <label for="price">Price per person (৳)</label>
            <input type="number" id="price" name="price" step="0.01" value="<?= h((string)$destination['price']) ?>" required>
          </div>
          <div class="field">
            <label for="duration">Duration</label>
            <input type="text" id="duration" name="duration" value="<?= h($destination['duration']) ?>" placeholder="e.g. 3 Days, 2 Nights">
          </div>
          <div class="field">
            <label for="rating">Rating (0–5)</label>
            <input type="number" id="rating" name="rating" step="0.1" min="0" max="5" value="<?= h((string)$destination['rating']) ?>">
          </div>
          <div class="field">
            <label for="image">Destination image</label>
            <?php if (!empty($destination['image'])): ?>
              <img src="../<?= h(image_url($destination['image'])) ?>" alt="Current image" style="width:120px; height:80px; object-fit:cover; border-radius:8px; border:1px solid var(--line); margin-bottom:10px;">
            <?php endif; ?>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
            <div class="hint">JPG, PNG, GIF, or WEBP up to 5 MB. Leave empty to keep the current image.</div>
          </div>
          <button type="submit" class="btn btn-primary">Save destination</button>
        </form>
      </div>
    </div>
  </div>
</div>

</body>
</html>
