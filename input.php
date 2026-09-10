<?php
require __DIR__ . '/koneksi.php';

$message = '';
$messageType = '';
$clearCurrentPreview = false;

if (isset($_SESSION['input_message'], $_SESSION['input_message_type'])) {
  $message = (string) $_SESSION['input_message'];
  $messageType = (string) $_SESSION['input_message_type'];
  unset($_SESSION['input_message'], $_SESSION['input_message_type']);
}

if (isset($_SESSION['clear_current_preview'])) {
  $clearCurrentPreview = (bool) $_SESSION['clear_current_preview'];
  unset($_SESSION['clear_current_preview']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
  $deleteId = filter_var($_POST['delete_id'], FILTER_VALIDATE_INT);
  $query = $koneksi->prepare('SELECT foto FROM konten WHERE id = :id LIMIT 1');
  $query->execute(['id' => $deleteId]);
  $content = $query->fetch();

  if (!$content) {
    $message = '';
    $messageType = 'error';
  } else {
    $uploadDirectory = realpath(__DIR__ . DIRECTORY_SEPARATOR . 'uploads');
    $filePath = $uploadDirectory ? realpath(__DIR__ . DIRECTORY_SEPARATOR . $content['foto']) : false;
    $isUploadFile = $uploadDirectory && $filePath && str_starts_with($filePath, $uploadDirectory . DIRECTORY_SEPARATOR);

    try {
      $query = $koneksi->prepare('DELETE FROM konten WHERE id = :id');
      $query->execute(['id' => $deleteId]);
      if ($isUploadFile) {
        @unlink($filePath);
      }
      $message = 'File berhasil dihapus.';
      $messageType = 'success';
    } catch (PDOException $exception) {
      $message = 'File gagal dihapus.';
      $messageType = 'error';
    }
  }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) {
  $editId = filter_var($_POST['edit_id'], FILTER_VALIDATE_INT);
  $title = trim((string) ($_POST['title'] ?? ''));
  $description = trim((string) ($_POST['description'] ?? ''));
  $category = (string) ($_POST['category'] ?? 'Certificate');
  $descriptionParts = array_filter([$title, $description], static fn (string $part): bool => $part !== '');
  $file = $_FILES['file'] ?? null;
  $query = $koneksi->prepare('SELECT foto FROM konten WHERE id = :id LIMIT 1');
  $query->execute(['id' => $editId]);
  $existingContent = $query->fetch();
  $newFilePath = null;
  $databasePath = $existingContent['foto'] ?? '';

  if (!in_array($category, ['Certificate', 'Game'], true)) {
    $message = 'Kategori tidak valid.';
    $messageType = 'error';
  } elseif (!$existingContent) {
    $message = 'Konten yang akan diedit tidak ditemukan.';
    $messageType = 'error';
  } elseif ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
    $allowedTypes = [
      'image/jpeg' => 'jpg',
      'image/png' => 'png',
      'application/pdf' => 'pdf',
    ];
    $fileType = $file['error'] === UPLOAD_ERR_OK
      ? (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name'])
      : '';

    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 25 * 1024 * 1024 || !isset($allowedTypes[$fileType])) {
      $message = 'File pengganti harus JPG, PNG, atau PDF dan maksimal 25 MB.';
      $messageType = 'error';
    } else {
      $uploadDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
      $fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$fileType];
      $newFilePath = $uploadDirectory . DIRECTORY_SEPARATOR . $fileName;
      $databasePath = 'uploads/' . $fileName;

      if (!move_uploaded_file($file['tmp_name'], $newFilePath)) {
        $message = 'File pengganti gagal disimpan.';
        $messageType = 'error';
        $newFilePath = null;
      }
    }
  }

  if ($messageType === '' && $existingContent) {
    try {
      $query = $koneksi->prepare('UPDATE konten SET foto = :foto, kategori = :kategori, deskripsi = :deskripsi WHERE id = :id');
      $query->execute([
        'foto' => $databasePath,
        'kategori' => $category,
        'deskripsi' => implode(PHP_EOL . PHP_EOL, $descriptionParts),
        'id' => $editId,
      ]);

      if ($newFilePath) {
        $uploadDirectory = realpath(__DIR__ . DIRECTORY_SEPARATOR . 'uploads');
        $oldFilePath = $uploadDirectory ? realpath(__DIR__ . DIRECTORY_SEPARATOR . $existingContent['foto']) : false;
        if ($uploadDirectory && $oldFilePath && str_starts_with($oldFilePath, $uploadDirectory . DIRECTORY_SEPARATOR)) {
          @unlink($oldFilePath);
        }
      }

      $_SESSION['input_message'] = 'Konten berhasil diperbarui.';
      $_SESSION['input_message_type'] = 'success';
      header('Location: input.php');
      exit;
    } catch (PDOException $exception) {
      if ($newFilePath) {
        @unlink($newFilePath);
      }
      $message = 'Konten gagal diperbarui.';
      $messageType = 'error';
    }
  }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim((string) ($_POST['title'] ?? ''));
  $description = trim((string) ($_POST['description'] ?? ''));
  $category = (string) ($_POST['category'] ?? 'Certificate');
  $file = $_FILES['file'] ?? null;

  if (!in_array($category, ['Certificate', 'Game'], true)) {
    $message = 'Kategori tidak valid.';
    $messageType = 'error';
  } elseif (!$file || $file['error'] !== UPLOAD_ERR_OK) {
    $message = 'File wajib dipilih dan harus berhasil diunggah.';
    $messageType = 'error';
  } elseif ($file['size'] > 25 * 1024 * 1024) {
    $message = 'Ukuran file maksimal 25 MB.';
    $messageType = 'error';
  } else {
    $allowedTypes = [
      'image/jpeg' => 'jpg',
      'image/png' => 'png',
      'application/pdf' => 'pdf',
    ];
    $fileType = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

    if (!isset($allowedTypes[$fileType])) {
      $message = 'Format file harus JPG, PNG, atau PDF.';
      $messageType = 'error';
    } else {
      $uploadDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
      if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true)) {
        $message = 'Folder upload tidak dapat dibuat.';
        $messageType = 'error';
      } else {
        $fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$fileType];
        $filePath = $uploadDirectory . DIRECTORY_SEPARATOR . $fileName;
        $databasePath = 'uploads/' . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
          $message = 'File gagal disimpan.';
          $messageType = 'error';
        } else {
          try {
            $descriptionParts = array_filter([$title, $description], static fn (string $part): bool => $part !== '');
            $query = $koneksi->prepare('INSERT INTO konten (foto, kategori, deskripsi) VALUES (:foto, :kategori, :deskripsi)');
            $query->execute([
              'foto' => $databasePath,
              'kategori' => $category,
              'deskripsi' => implode(PHP_EOL . PHP_EOL, $descriptionParts),
            ]);
            $_SESSION['input_message'] = 'Konten berhasil disimpan.';
            $_SESSION['input_message_type'] = 'success';
            $_SESSION['clear_current_preview'] = true;
            header('Location: input.php');
            exit;
          } catch (PDOException $exception) {
            @unlink($filePath);
            $message = 'Konten gagal disimpan ke database.';
            $messageType = 'error';
          }
        }
      }
    }
  }
}

$contentItems = $koneksi->query('SELECT id, foto, kategori, deskripsi FROM konten ORDER BY id DESC')->fetchAll();
$selectedId = filter_input(INPUT_GET, 'edit_id', FILTER_VALIDATE_INT);
$currentItem = null;
if ($selectedId) {
  foreach ($contentItems as $contentItem) {
    if ((int) $contentItem['id'] === $selectedId) {
      $currentItem = $contentItem;
      break;
    }
  }
}
$currentDescriptionParts = $currentItem ? preg_split('/\R\R/', (string) $currentItem['deskripsi'], 2) : [];
$currentTitle = trim((string) ($currentDescriptionParts[0] ?? ''));
$currentDescription = trim((string) ($currentDescriptionParts[1] ?? ''));
$currentCategory = (string) ($currentItem['kategori'] ?? 'Certificate');
$currentPath = (string) ($currentItem['foto'] ?? '');
$currentExtension = strtolower(pathinfo($currentPath, PATHINFO_EXTENSION));
?>
<!doctype html>
<html lang="en"><head>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Manrope:wght@400;500;600;700&display=swap">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Collector — New submission</title>

<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;}
html,body{width:100%;min-height:100vh;overflow-x:hidden;max-width:100%;}
body{font-family:var(--gesso-font-body),sans-serif;color:var(--gesso-fg);background:var(--gesso-canvas);line-height:1.4;}
img,svg{display:block;max-width:100%;}
button{font:inherit;color:inherit;background:none;border:none;cursor:pointer;}
a{color:inherit;text-decoration:none;}
h1,h2,h3{text-wrap:balance}
p,li{text-wrap:pretty}

:root {
  --gesso-canvas: #0A0A0A;
  --gesso-surface: #3f4d80;
  --gesso-surface-recessed: #0a0a0a;
  --gesso-fg: #FFFFFF;
  --gesso-fg-muted: #8A8A8E;
  --gesso-accent: #3D5AFE;
  --gesso-accent-2: #7745f4;
  --gesso-on-accent: #FFFFFF;
  --gesso-charcoal: #1c1c1e;
  --gesso-font-display:"Geist", system-ui, -apple-system, sans-serif;
  --gesso-font-body:"Manrope", system-ui, -apple-system, sans-serif;
  --gesso-radius-sm: 8px; --gesso-radius-md: 16px; --gesso-radius-lg: 24px; --gesso-radius-full: 9999px;
  --gesso-duration-fast: 100ms; --gesso-easing-default: cubic-bezier(0.4,0,0.2,1);
}

body {
  padding-left: clamp(20px, 5vw, 64px);
  padding-right: clamp(20px, 5vw, 64px);
}

.wrap { max-width: 1280px; margin-inline: auto; }

.topbar {
  display: flex; align-items: center; justify-content: space-between;
  padding-block: 20px;
  gap: 16px; flex-wrap: wrap;
}
.brand { display: flex; align-items: center; gap: 12px; }
.brand-mark {
  width: 36px; height: 36px; border-radius: var(--gesso-radius-sm);
  background: var(--gesso-accent); display: flex; align-items: center; justify-content: center;
  color: var(--gesso-on-accent);
}
.brand-mark svg { width: 18px; height: 18px; }
.brand-text { display: flex; flex-direction: column; }
.brand-text .name { font-family: var(--gesso-font-display); font-weight: 700; font-size: 16px; line-height: 1.2; color: var(--gesso-fg); }
.brand-text .sub { font-size: 12px; color: var(--gesso-fg-muted); line-height: 1.3; }

.topbar-actions { display: flex; align-items: center; gap: 12px; }
.icon-btn {
  width: 36px; height: 36px; border-radius: var(--gesso-radius-full);
  display: flex; align-items: center; justify-content: center;
  background: var(--gesso-charcoal); color: var(--gesso-fg-muted);
  transition: color var(--gesso-duration-fast) var(--gesso-easing-default), background var(--gesso-duration-fast) var(--gesso-easing-default);
}
.icon-btn:hover { color: var(--gesso-fg); background: color-mix(in srgb, var(--gesso-charcoal) 85%, white 15%); }
.icon-btn:focus-visible { outline: 2px solid var(--gesso-fg); outline-offset: 2px; }
.icon-btn svg { width: 18px; height: 18px; }

.btn-primary {
  display: inline-flex; align-items: center; gap: 8px;
  background: var(--gesso-accent); color: var(--gesso-on-accent);
  font-family: var(--gesso-font-body); font-weight: 700; font-size: 14px;
  padding: 12px 20px; border-radius: var(--gesso-radius-full);
  transition: filter var(--gesso-duration-fast) var(--gesso-easing-default), transform var(--gesso-duration-fast) var(--gesso-easing-default);
  border: none; cursor: pointer;
}
.btn-primary:hover { filter: brightness(1.08); }
.btn-primary:active { transform: translateY(1px) scale(0.98); }
.btn-primary:focus-visible { outline: 2px solid var(--gesso-fg); outline-offset: 2px; }
.btn-primary svg { width: 16px; height: 16px; }

.btn-ghost {
  display: inline-flex; align-items: center; gap: 8px;
  background: transparent; color: var(--gesso-accent);
  font-family: var(--gesso-font-body); font-weight: 600; font-size: 14px;
  padding: 12px 16px; border-radius: var(--gesso-radius-full);
  transition: background var(--gesso-duration-fast) var(--gesso-easing-default);
  border: none; cursor: pointer;
}
.btn-ghost:hover { background: rgba(255,255,255,0.05); }
.btn-ghost:focus-visible { outline: 2px solid var(--gesso-fg); outline-offset: 2px; }

.page-header {
  padding-block: 8px 24px;
  display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; flex-wrap: wrap;
}
.page-header h1 {
  font-family: var(--gesso-font-display); font-weight: 700;
  font-size: clamp(24px, 2.6vw, 32px); line-height: 1.1; color: var(--gesso-fg);
}
.page-header .desc { color: var(--gesso-fg-muted); font-size: 14px; margin-top: 8px; }

.work-surface {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(min(100%, 460px), 1fr));
  gap: clamp(16px, 2.5vw, 24px);
  padding-bottom: 64px;
}

.gallery-panel {
  background: var(--gesso-charcoal);
  border-radius: var(--gesso-radius-lg);
  padding: 24px;
  display: flex; flex-direction: column; gap: 20px;
}
.gallery-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
.gallery-label { display: flex; align-items: center; gap: 8px; color: var(--gesso-fg-muted); font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; }
.gallery-label svg { width: 16px; height: 16px; }

.hero-count-block { display: flex; align-items: baseline; gap: 12px; }
.hero-count {
  font-family: var(--gesso-font-display); font-weight: 800;
  font-size: 40px; line-height: 40px; color: var(--gesso-accent);
  overflow-wrap: break-word;
}
.hero-count-qualifier { font-size: 14px; color: var(--gesso-fg-muted); font-weight: 500; }

.progress-viz-wrap { display: flex; flex-direction: column; gap: 8px; }
.progress-bars { display: flex; align-items: flex-end; gap: 8px; height: 56px; }
.progress-bars .bar { flex: 1 1 0; height: 100%; display: flex; align-items: flex-end; }
.progress-bars .bar-fill {
  width: 100%; border-radius: var(--gesso-radius-full);
  background: var(--gesso-accent);
  transition: filter var(--gesso-duration-fast) var(--gesso-easing-default);
}
.progress-bars .bar:hover .bar-fill { filter: brightness(1.15); }
.progress-caption { font-size: 12px; color: var(--gesso-fg-muted); }

.gallery-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(96px, 1fr));
  gap: 12px;
}
.thumb {
  aspect-ratio: 1/1; border-radius: var(--gesso-radius-md);
  background: var(--gesso-surface); overflow: hidden; position: relative;
  display: flex; align-items: flex-end;
}
.thumb img { width: 100%; height: 100%; object-fit: cover; }
.thumb-delete {
  position: absolute; top: 8px; right: 8px; z-index: 2;
  width: 28px; height: 28px; border-radius: var(--gesso-radius-full);
  display: flex; align-items: center; justify-content: center;
  background: rgba(10,10,10,0.78); color: var(--gesso-fg-muted);
}
.thumb-delete:hover { color: #ffb0b0; background: rgba(10,10,10,0.95); }
.thumb-delete:focus-visible { outline: 2px solid var(--gesso-fg); outline-offset: 2px; }
.thumb-delete svg { width: 15px; height: 15px; }
.thumb-edit {
  position: absolute; top: 8px; left: 8px; z-index: 2;
  width: 28px; height: 28px; border-radius: var(--gesso-radius-full);
  display: flex; align-items: center; justify-content: center;
  background: rgba(10,10,10,0.78); color: var(--gesso-fg-muted);
}
.thumb-edit:hover { color: var(--gesso-fg); background: rgba(10,10,10,0.95); }
.thumb-edit:focus-visible { outline: 2px solid var(--gesso-fg); outline-offset: 2px; }
.thumb-edit svg { width: 15px; height: 15px; }
.thumb .thumb-tag {
  position: absolute; bottom: 8px; left: 8px; right: 8px;
  font-size: 10px; font-weight: 700; color: var(--gesso-fg);
  background: color-mix(in srgb, var(--gesso-canvas) 55%, transparent);
  padding: 4px 8px; border-radius: var(--gesso-radius-full);
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.thumb-slot-empty {
  aspect-ratio: 1/1; border-radius: var(--gesso-radius-md);
  background: transparent; border: 1.5px dashed rgba(255,255,255,0.05);
  display: flex; align-items: center; justify-content: center;
  color: var(--gesso-fg-muted);
  transition: background var(--gesso-duration-fast) var(--gesso-easing-default);
}
.thumb-slot-empty:hover { background: rgba(255,255,255,0.04); }
.thumb-slot-empty svg { width: 20px; height: 20px; }

.detail-panel {
  background: var(--gesso-surface);
  border-radius: var(--gesso-radius-lg);
  padding: 32px;
  display: flex; flex-direction: column; gap: 24px;
}
.detail-panel-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
.detail-panel-head .eyebrow { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: rgba(255,255,255,0.7); }
.detail-panel-head .filename { font-family: var(--gesso-font-display); font-weight: 700; font-size: 18px; color: var(--gesso-fg); margin-top: 4px; }

.dropzone {
  border-radius: var(--gesso-radius-lg);
  background: var(--gesso-surface-recessed);
  border: 1.5px dashed rgba(255,255,255,0.05);
  min-height: 220px;
  display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px;
  text-align: center; padding: 32px;
  cursor: pointer;
  transition: background var(--gesso-duration-fast) var(--gesso-easing-default), border-color var(--gesso-duration-fast) var(--gesso-easing-default);
}
.dropzone:hover { background: color-mix(in srgb, var(--gesso-surface-recessed) 85%, white 15%); }
.dropzone:focus-visible { outline: 2px solid var(--gesso-fg); outline-offset: 2px; }
.dropzone-icon {
  width: 56px; height: 56px; border-radius: var(--gesso-radius-full);
  background: var(--gesso-accent); display: flex; align-items: center; justify-content: center;
  color: var(--gesso-on-accent);
}
.dropzone-icon svg { width: 24px; height: 24px; }
.dropzone-title { font-family: var(--gesso-font-body); font-weight: 700; font-size: 15px; color: var(--gesso-fg); }
.dropzone-sub { font-size: 13px; color: rgba(255,255,255,0.6); }
.dropzone-formats { font-size: 11px; color: rgba(255,255,255,0.45); }
.current-preview { width: 100%; max-height: 180px; object-fit: contain; border-radius: var(--gesso-radius-sm); }
.current-file-label { color: var(--gesso-fg-muted); font-size: 13px; font-weight: 700; text-transform: uppercase; }

.field-group { display: flex; flex-direction: column; gap: 16px; }
.field { display: flex; flex-direction: column; gap: 8px; }
.field label { font-size: 12px; font-weight: 700; color: rgba(255,255,255,0.65); text-transform: uppercase; letter-spacing: 0.05em; }
.field input, .field textarea, .field select {
  background: var(--gesso-surface-recessed);
  border: none; border-radius: var(--gesso-radius-sm);
  color: var(--gesso-fg); font-family: var(--gesso-font-body); font-size: 14px;
  padding: 12px 16px; width: 100%;
  transition: background var(--gesso-duration-fast) var(--gesso-easing-default);
}
.field input::placeholder, .field textarea::placeholder { color: rgba(255,255,255,0.3); }
.field input:focus, .field textarea:focus, .field select:focus { background: color-mix(in srgb, var(--gesso-surface-recessed) 90%, white 10%); outline: none; }
.field input:focus-visible, .field textarea:focus-visible, .field select:focus-visible { outline: 2px solid var(--gesso-fg); outline-offset: 2px; }
.field textarea { resize: vertical; min-height: 88px; }

.tag-row { display: flex; flex-wrap: wrap; gap: 8px; }
.tag-chip {
  display: inline-flex; align-items: center; gap: 8px;
  background: rgba(255,255,255,0.06); color: var(--gesso-fg);
  font-size: 13px; font-weight: 600; padding: 8px 16px; border-radius: var(--gesso-radius-full);
  white-space: nowrap; cursor: pointer;
  transition: background var(--gesso-duration-fast) var(--gesso-easing-default);
}
.tag-chip:hover { background: rgba(255,255,255,0.1); }
.tag-chip.add { background: transparent; color: rgba(255,255,255,0.55); }
.tag-chip.add:hover { background: rgba(255,255,255,0.05); }
.tag-chip svg { width: 14px; height: 14px; }

.detail-actions { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding-top: 8px; }

.form-message { padding: 12px 16px; border-radius: var(--gesso-radius-sm); font-size: 13px; }
.form-message.success { background: rgba(198,245,66,0.14); color: #d8ff77; }
.form-message.error { background: rgba(255,100,100,0.14); color: #ffb0b0; }
.file-placeholder { height: 100%; min-height: 96px; display: flex; align-items: center; justify-content: center; color: var(--gesso-fg-muted); background: var(--gesso-surface); font-size: 12px; font-weight: 700; text-transform: uppercase; }

@media (max-width: 640px) {
  .work-surface { grid-template-columns: 1fr; }
  .gallery-grid { grid-template-columns: repeat(auto-fit, minmax(80px, 1fr)); }
}

@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after { animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; transition-duration: 0.01ms !important; }
}
</style>
</head>
<body>

<div class="wrap">

  <section class="work-surface">

    <div class="gallery-panel">
      <div class="gallery-head">
        <div class="gallery-label">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3v18M17 3v18m4-14H3m18 10H3"></path></svg>
          Uploaded files
        </div>
      </div>

      <div class="hero-count-block">
        <span class="hero-count"><?= count($contentItems) ?></span>
        <span class="hero-count-qualifier">files attached</span>
      </div>

      <section class="progress-viz-wrap">
        <div class="progress-bars">
          <div class="bar"><div class="bar-fill" style="height:29%;"></div></div>
          <div class="bar"><div class="bar-fill" style="height:57%;"></div></div>
          <div class="bar"><div class="bar-fill" style="height:14%;"></div></div>
          <div class="bar"><div class="bar-fill" style="height:71%;"></div></div>
          <div class="bar"><div class="bar-fill" style="height:43%;"></div></div>
          <div class="bar"><div class="bar-fill" style="height:86%;"></div></div>
          <div class="bar"><div class="bar-fill" style="height:100%;"></div></div>
        </div>
        <div class="progress-caption">Uploads this week · peaking today at 7</div>
      </section>

      <div class="gallery-grid">
        <?php foreach ($contentItems as $item): ?>
          <?php
          $descriptionParts = preg_split('/\R\R/', (string) $item['deskripsi'], 2);
          $itemTitle = trim((string) ($descriptionParts[0] ?? 'File upload'));
          $itemPath = (string) $item['foto'];
          $itemExtension = strtolower(pathinfo($itemPath, PATHINFO_EXTENSION));
          ?>
          <div class="thumb">
            <a class="thumb-edit" href="?edit_id=<?= (int) $item['id'] ?>" aria-label="Edit <?= htmlspecialchars($itemTitle, ENT_QUOTES, 'UTF-8') ?>" title="Edit file">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1l1-4Z"></path></svg>
            </a>
            <form method="post" onsubmit="return confirm('Hapus file ini?');">
              <input type="hidden" name="delete_id" value="<?= (int) $item['id'] ?>">
              <button class="thumb-delete" type="submit" aria-label="Hapus <?= htmlspecialchars($itemTitle, ENT_QUOTES, 'UTF-8') ?>" title="Hapus file">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"></path><path d="M8 6V4h8v2"></path><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v5M14 11v5"></path></svg>
              </button>
            </form>
            <?php if (in_array($itemExtension, ['jpg', 'jpeg', 'png'], true)): ?>
              <img src="<?= htmlspecialchars($itemPath, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($itemTitle, ENT_QUOTES, 'UTF-8') ?>">
            <?php else: ?>
              <div class="file-placeholder"><?= htmlspecialchars($itemExtension ?: 'file', ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <span class="thumb-tag"><?= htmlspecialchars($itemTitle, ENT_QUOTES, 'UTF-8') ?></span>
          </div>
        <?php endforeach; ?>
        <div class="thumb-slot-empty" role="button" tabindex="0" aria-label="Add another file">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-7-7v14"></path></svg>
        </div>
      </div>
    </div>

    <div class="detail-panel">
      <?php if ($message !== ''): ?>
        <div class="form-message <?= htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8') ?>" role="alert">
          <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endif; ?>

      <form id="content-form" method="post" enctype="multipart/form-data">
      <?php if ($currentItem): ?>
        <input type="hidden" name="edit_id" value="<?= (int) $currentItem['id'] ?>">
      <?php endif; ?>
      <div class="detail-panel-head">
        <div>
          <div class="eyebrow">Current file</div>
          <div class="filename" id="current-filename"><?= htmlspecialchars($currentTitle ?: 'Belum ada file', ENT_QUOTES, 'UTF-8') ?></div>
        </div>
        <button class="icon-btn" aria-label="Remove file">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6L6 18M6 6l12 12"></path></svg>
        </button>
      </div>

      <label class="dropzone" for="content-file">
        <?php if ($currentItem && in_array($currentExtension, ['jpg', 'jpeg', 'png'], true)): ?>
          <img id="current-preview" class="current-preview" src="<?= htmlspecialchars($currentPath, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($currentTitle, ENT_QUOTES, 'UTF-8') ?>">
        <?php else: ?>
          <div id="current-preview" class="dropzone-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12m5-7l-5-5l-5 5m14 7v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path></svg>
          </div>
        <?php endif; ?>
        <div class="dropzone-title">Drag and drop a file here</div>
        <div class="dropzone-sub">or click to browse from your device</div>
        <div class="dropzone-formats">Supports JPG, PNG, PDF up to 25 MB</div>
        <input id="content-file" name="file" type="file" accept=".jpg,.jpeg,.png,.pdf" <?= $currentItem ? '' : 'required' ?> hidden>
      </label>

      <div class="field-group">
        <div class="field">
          <label for="f-category">Category</label>
          <select id="f-category" name="category">
            <option value="Certificate" <?= $currentCategory === 'Certificate' ? 'selected' : '' ?>>Certificate</option>
            <option value="Game" <?= $currentCategory === 'Game' ? 'selected' : '' ?>>Game work</option>
          </select>
        </div>
        <div class="field">
          <label for="f-title">Title</label>
          <input id="f-title" name="title" type="text" placeholder="e.g. Packaging final render" value="<?= htmlspecialchars($currentTitle, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="field">
          <label for="f-desc">Description</label>
          <textarea id="f-desc" name="description" placeholder="Add context notes for this file..."><?= htmlspecialchars($currentDescription, ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>
      </div>

      <div class="detail-actions">
        <a class="btn-ghost" href="login.php?logout=1">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><path d="m16 17 5-5-5-5"></path><path d="M21 12H9"></path></svg>
          Logout
        </a>
        <button class="btn-primary" type="submit">
          <?= $currentItem ? 'Update details' : 'Save details' ?>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"></path></svg>
        </button>
      </div>
      </form>
    </div>

  </section>
</div>
<script>
const contentFile = document.getElementById('content-file');
let currentPreview = document.getElementById('current-preview');
const currentFilename = document.getElementById('current-filename');

contentFile.addEventListener('change', () => {
  const selectedFile = contentFile.files[0];
  if (!selectedFile) {
    return;
  }

  currentFilename.textContent = selectedFile.name;
  if (!selectedFile.type.startsWith('image/')) {
    if (currentPreview.tagName === 'IMG') {
      const fileLabel = document.createElement('div');
      fileLabel.id = 'current-preview';
      currentPreview.replaceWith(fileLabel);
      currentPreview = fileLabel;
    }
    currentPreview.className = 'current-file-label';
    currentPreview.textContent = selectedFile.type === 'application/pdf' ? 'PDF' : 'FILE';
    return;
  }

  const previewUrl = URL.createObjectURL(selectedFile);
  if (currentPreview.tagName === 'IMG') {
    currentPreview.src = previewUrl;
    return;
  }

  const image = document.createElement('img');
  image.id = 'current-preview';
  image.className = 'current-preview';
  image.alt = selectedFile.name;
  image.src = previewUrl;
  currentPreview.replaceWith(image);
  currentPreview = image;
});
</script>
</body></html>