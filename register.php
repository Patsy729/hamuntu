<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$message = '';
$error = '';

function upload_document(array $file, string $prefix, array &$errors = []): ?string
{
    if (!isset($file['name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Upload failed for ' . strtoupper($prefix) . ' document.';
        return null;
    }

    $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    $originalName = $file['name'];
    $tmpName = $file['tmp_name'];
    $size = (int)$file['size'];
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions, true)) {
        $errors[] = strtoupper($prefix) . ' document must be PDF, JPG, JPEG, or PNG.';
        return null;
    }

    if ($size > $maxSize) {
        $errors[] = strtoupper($prefix) . ' document must not exceed 5MB.';
        return null;
    }

    $uploadDir = __DIR__ . '/uploads/documents/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $safeName = $prefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
    $destination = $uploadDir . $safeName;

    if (!move_uploaded_file($tmpName, $destination)) {
        $errors[] = 'Failed to save ' . strtoupper($prefix) . ' document.';
        return null;
    }

    return 'uploads/documents/' . $safeName;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $birthday = trim($_POST['birthday'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $gender = trim($_POST['gender'] ?? '');
    $marital_status = trim($_POST['marital_status'] ?? '');
    $organizer_type = trim($_POST['organizer_type'] ?? '');
    $organizer_status = trim($_POST['organizer_status'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = trim($_POST['role'] ?? '');

    $bir_document = null;
    $business_permit = null;
    $uploadErrors = [];

    if (!in_array($role, ['organizer', 'client'], true)) {
        $error = 'Invalid account type.';
    } elseif ($full_name === '' || $email === '' || $password === '') {
        $error = 'Please fill in all required fields.';
    } else {
        if ($role === 'organizer') {
            if (
                $address === '' ||
                $birthday === '' ||
                $age <= 0 ||
                $gender === '' ||
                $marital_status === '' ||
                $organizer_type === '' ||
                $organizer_status === ''
            ) {
                $error = 'Please complete all organizer details.';
            }

            if (!isset($_FILES['bir_document']) || $_FILES['bir_document']['error'] === UPLOAD_ERR_NO_FILE) {
                $error = 'BIR document is required for organizer registration.';
            }

            if (!isset($_FILES['business_permit']) || $_FILES['business_permit']['error'] === UPLOAD_ERR_NO_FILE) {
                $error = 'Business Permit is required for organizer registration.';
            }
        }

        if ($error === '') {
            $check = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $check->execute([$email]);

            if ($check->fetch()) {
                $error = 'Email already exists.';
            } else {
                if ($role === 'organizer') {
                    $bir_document = upload_document($_FILES['bir_document'], 'bir', $uploadErrors);
                    $business_permit = upload_document($_FILES['business_permit'], 'permit', $uploadErrors);

                    if (!empty($uploadErrors)) {
                        $error = implode(' ', $uploadErrors);
                    }
                }
            }
        }

        if ($error === '') {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $status = ($role === 'organizer') ? 'pending' : 'active';

            $stmt = $pdo->prepare("
                INSERT INTO users (
                    full_name,
                    address,
                    birthday,
                    age,
                    gender,
                    marital_status,
                    organizer_type,
                    organizer_status,
                    bir_document,
                    business_permit,
                    email,
                    password,
                    role,
                    status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            if ($role === 'organizer') {
                $stmt->execute([
                    $full_name,
                    $address,
                    $birthday,
                    $age,
                    $gender,
                    $marital_status,
                    $organizer_type,
                    $organizer_status,
                    $bir_document,
                    $business_permit,
                    $email,
                    $hashedPassword,
                    $role,
                    $status
                ]);
            } else {
                $stmt->execute([
                    $full_name,
                    null,
                    null,
                    null,
                    null,
                    null,
                    null,
                    null,
                    null,
                    null,
                    $email,
                    $hashedPassword,
                    $role,
                    $status
                ]);
            }

            $message = ($role === 'organizer')
                ? 'Organizer account created successfully. Please wait for admin verification of your BIR and Business Permit.'
                : 'Account created successfully. You may now log in.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
      <div class="card shadow-sm hero-card">
        <div class="card-body p-4">
          <h2 class="text-center fw-bold">Create HAMUNTU Account</h2>
          <p class="text-center text-muted mb-4">Register as Organizer or Client</p>

          <?php if ($message): ?>
            <div class="alert alert-success"><?php echo e($message); ?></div>
          <?php endif; ?>

          <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo e($error); ?></div>
          <?php endif; ?>

          <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" name="full_name" class="form-control" value="<?php echo e($_POST['full_name'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Role</label>
              <select name="role" id="role" class="form-select" required onchange="toggleOrganizerFields()">
                <option value="">Select role</option>
                <option value="organizer" <?php echo (($_POST['role'] ?? '') === 'organizer') ? 'selected' : ''; ?>>Organizer</option>
                <option value="client" <?php echo (($_POST['role'] ?? '') === 'client') ? 'selected' : ''; ?>>Client</option>
              </select>
            </div>

            <div id="organizer-fields" style="display:none;">
              <hr>
              <h5 class="mb-3">Organizer Details</h5>

              <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2"><?php echo e($_POST['address'] ?? ''); ?></textarea>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Birthday</label>
                  <input type="date" name="birthday" id="birthday" class="form-control" value="<?php echo e($_POST['birthday'] ?? ''); ?>" onchange="computeAge()">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Age</label>
                  <input type="number" name="age" id="age" class="form-control" value="<?php echo e($_POST['age'] ?? ''); ?>" min="1">
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Gender</label>
                  <select name="gender" class="form-select">
                    <option value="">Select gender</option>
                    <option value="Male" <?php echo (($_POST['gender'] ?? '') === 'Male') ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo (($_POST['gender'] ?? '') === 'Female') ? 'selected' : ''; ?>>Female</option>
                    <option value="Prefer not to say" <?php echo (($_POST['gender'] ?? '') === 'Prefer not to say') ? 'selected' : ''; ?>>Prefer not to say</option>
                  </select>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">Marital Status</label>
                  <select name="marital_status" class="form-select">
                    <option value="">Select marital status</option>
                    <option value="Single" <?php echo (($_POST['marital_status'] ?? '') === 'Single') ? 'selected' : ''; ?>>Single</option>
                    <option value="Married" <?php echo (($_POST['marital_status'] ?? '') === 'Married') ? 'selected' : ''; ?>>Married</option>
                    <option value="Widowed" <?php echo (($_POST['marital_status'] ?? '') === 'Widowed') ? 'selected' : ''; ?>>Widowed</option>
                    <option value="Separated" <?php echo (($_POST['marital_status'] ?? '') === 'Separated') ? 'selected' : ''; ?>>Separated</option>
                  </select>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Organizer Type</label>
                  <select name="organizer_type" class="form-select">
                    <option value="">Select organizer type</option>
                    <option value="Individual" <?php echo (($_POST['organizer_type'] ?? '') === 'Individual') ? 'selected' : ''; ?>>Individual</option>
                    <option value="Company" <?php echo (($_POST['organizer_type'] ?? '') === 'Company') ? 'selected' : ''; ?>>Company</option>
                    <option value="School" <?php echo (($_POST['organizer_type'] ?? '') === 'School') ? 'selected' : ''; ?>>School</option>
                    <option value="Community Group" <?php echo (($_POST['organizer_type'] ?? '') === 'Community Group') ? 'selected' : ''; ?>>Community Group</option>
                    <option value="Church" <?php echo (($_POST['organizer_type'] ?? '') === 'Church') ? 'selected' : ''; ?>>Church</option>
                    <option value="NGO" <?php echo (($_POST['organizer_type'] ?? '') === 'NGO') ? 'selected' : ''; ?>>NGO</option>
                    <option value="Others" <?php echo (($_POST['organizer_type'] ?? '') === 'Others') ? 'selected' : ''; ?>>Others</option>
                  </select>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">Organizer Status</label>
                  <select name="organizer_status" class="form-select">
                    <option value="">Select organizer status</option>
                    <option value="Active" <?php echo (($_POST['organizer_status'] ?? '') === 'Active') ? 'selected' : ''; ?>>Active</option>
                    <option value="Freelance" <?php echo (($_POST['organizer_status'] ?? '') === 'Freelance') ? 'selected' : ''; ?>>Freelance</option>
                    <option value="Registered" <?php echo (($_POST['organizer_status'] ?? '') === 'Registered') ? 'selected' : ''; ?>>Registered</option>
                    <option value="Accredited" <?php echo (($_POST['organizer_status'] ?? '') === 'Accredited') ? 'selected' : ''; ?>>Accredited</option>
                    <option value="Pending" <?php echo (($_POST['organizer_status'] ?? '') === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                  </select>
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Upload BIR Document</label>
                <input type="file" name="bir_document" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                <div class="form-text">Allowed: PDF, JPG, JPEG, PNG. Max: 5MB.</div>
              </div>

              <div class="mb-3">
                <label class="form-label">Upload Business Permit</label>
                <input type="file" name="business_permit" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                <div class="form-text">Allowed: PDF, JPG, JPEG, PNG. Max: 5MB.</div>
              </div>
            </div>

            <hr>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?php echo e($_POST['email'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success w-100">Register</button>
          </form>

          <div class="text-center mt-3">
            <a href="index.php">Back to login</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function toggleOrganizerFields() {
    const role = document.getElementById('role').value;
    const organizerFields = document.getElementById('organizer-fields');
    organizerFields.style.display = (role === 'organizer') ? 'block' : 'none';
}

function computeAge() {
    const birthday = document.getElementById('birthday').value;
    const ageField = document.getElementById('age');

    if (!birthday) {
        ageField.value = '';
        return;
    }

    const birthDate = new Date(birthday);
    const today = new Date();

    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDiff = today.getMonth() - birthDate.getMonth();

    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }

    ageField.value = age > 0 ? age : '';
}

document.addEventListener('DOMContentLoaded', function () {
    toggleOrganizerFields();
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>