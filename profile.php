<?php
session_start();
require 'php/db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// If user not found, destroy session
if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit();
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile - Zeduca</title>
<link rel="icon" type="image/svg" href="image/al.svg">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body {
  max-width: 1900px; /* Limit for PC view */
  margin: 0 auto;
  background-color: #f8fafc;
  padding: 20px; /* Reduced for mobile */
  font-family: 'Poppins', sans-serif;
}

/* Responsive container styling */
.container,
.profile-section,
.card {
  width: 100%;
  max-width: 1800px;
  margin: 0 auto;
}

/* Add more spacing and responsiveness */
.profile-section {
  padding: 40px 60px; /* Larger on PC */
}

.card {
  padding: 25px 35px;
  margin-bottom: 30px;
  border-radius: 0.75rem; /* Rounded corners for better look */
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05); /* Subtle shadow for PC */
}

/* Optional: make progress and info boxes larger and responsive */
.stats-box {
  flex: 1;
  min-width: 350px;
  margin: 15px;
}

.tab-content { display: none; }
.tab-content.active { display: block; }
.tab-btn {
  padding: 0.75rem 1rem;
  font-weight: 600;
  color: #64748b;
  border-bottom: 3px solid transparent;
  transition: color 0.3s ease, border-color 0.3s ease, background-color 0.3s ease;
  white-space: nowrap;
  border-radius: 0.5rem 0.5rem 0 0; /* Slight rounding for PC */
}
.tab-btn:hover {
  background-color: rgba(20, 184, 166, 0.1); /* Hover effect */
}
.tab-btn.active {
  border-bottom-color: #14b8a6;
  color: #0d9488;
  background-color: rgba(20, 184, 166, 0.15); /* Active state highlight */
}
.tab-scroll {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
  display: flex;
  gap: 1rem; /* Spacing between tabs */
}
.tab-scroll::-webkit-scrollbar {
  display: none; /* Hide scrollbar for mobile */
}

/* Form styling with responsiveness */
.form-label {
  font-size: 0.875rem;
  font-weight: 500;
  color: #475569;
  display: block;
  margin-bottom: 0.5rem; /* Consistent spacing */
}

.form-input {
  width: 100%; /* Full-width on mobile */
  background-color: white;
  border: 1px solid #cbd5e1;
  border-radius: 0.5rem;
  padding: 0.75rem 1rem;
  font-size: 1rem;
  color: #1e293b;
  transition: border-color 0.2s, box-shadow 0.2s;
}
.form-input:focus {
  outline: none;
  border-color: #14b8a6;
  box-shadow: 0 0 0 3px rgba(20,184,166,0.2);
}

.input-icon-wrapper {
  position: relative;
}
.form-icon {
  position: absolute;
  top: 50%;
  left: 1rem;
  transform: translateY(-50%);
  color: #94a3b8;
  transition: color 0.3s ease;
}
.form-input-with-icon {
  padding-left: 2.75rem; /* Adjusted for icon */
}
.input-icon-wrapper:focus-within .form-icon {
  color: #14b8a6;
}

@media (min-width: 1600px) {
  body {
    padding: 40px;
  }
  .profile-section {
    padding: 60px 100px;
  }
  .card {
    padding: 35px 50px;
  }
}

/* Responsive adjustments for grids and sections */
@media (max-width: 768px) { /* Mobile-specific tweaks */
  body {
    padding: 10px; /* Less padding on mobile */
  }
  .profile-section {
    padding: 20px 10px; /* Reduced padding */
  }
  .card {
    padding: 15px;
  }
  .tab-btn {
    padding: 0.5rem 0.75rem; /* Smaller buttons for mobile */
    font-size: 0.875rem; /* Smaller font */
  }
  .form-input {
    font-size: 0.9rem; /* Slightly smaller text */
  }
  /* Ensure grids stack */
  .grid-cols-1.md\\:grid-cols-3 {
    grid-template-columns: 1fr; /* Force single column on mobile */
  }
  .grid-cols-1.sm\\:grid-cols-2 {
    grid-template-columns: 1fr; /* Stack on mobile */
  }
}

/* Additional styling for better visuals */
header, .header {
  padding: 1rem 0; /* Consistent header padding */
}
button {
  transition: background-color 0.3s ease, transform 0.2s ease; /* Smooth transitions */
}
button:hover {
  transform: translateY(-2px); /* Slight lift on hover for PC */
}
img#image-preview {
  border: 2px solid #cbd5e1; /* Border for profile image */
  transition: border-color 0.3s ease;
}
img#image-preview:hover {
  border-color: #14b8a6; /* Hover effect */
}
</style>
</head>
<body class="bg-slate-50 text-slate-800">

<div class="max-w-7xl mx-auto p-6 lg:p-12 xl:p-16">

  <!-- Header -->
  <div class="flex flex-col sm:flex-row justify-between items-center mb-6 sm:mb-10 gap-4">
    <a href="view_profile.php" class="text-teal-600 hover:text-teal-700 transition-colors text-sm md:text-base font-semibold flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Back to Home </a>

    <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-300 shadow-sm hover:shadow-md text-sm md:text-base flex items-center">
                <i class="fas fa-sign-out-alt mr-2"></i>Logout </a> 
    </div>

  <!-- Title -->
  <div class="text-center sm:text-left mb-8">
    <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-slate-900">Edit Profile</h1>
    <p class="text-slate-500 mt-1 text-sm md:text-base">Manage your personal, academic, and skill information.</p>
  </div>

  <!-- Success/Error Messages -->
  <?php if(isset($_GET['success'])): ?>
      <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded-md mb-6 shadow-sm">Profile updated successfully!</div> <!-- Added shadow -->
  <?php endif; ?>
  <?php if(isset($_GET['error'])): ?>
      <div class="bg-red-100 border-l-4 border-red-500 text-red-800 p-4 rounded-md mb-6 shadow-sm">Failed to update profile. Please try again.</div> <!-- Added shadow -->
  <?php endif; ?>

  <!-- Form -->
  <form action="php/update_profile.php" method="POST" enctype="multipart/form-data" class="bg-white p-5 sm:p-8 md:p-10 rounded-lg border border-slate-200 shadow-lg md:shadow-xl">
    
    <!-- Tabs -->
    <div class="border-b border-slate-200 mb-6 tab-scroll flex space-x-4 sm:space-x-8 overflow-hidden sm:overflow-auto">
      <button type="button" class="tab-btn active" data-tab-target="#basic-info"><i class="fas fa-user mr-2"></i>Basic Info</button>
      <button type="button" class="tab-btn" data-tab-target="#education"><i class="fas fa-graduation-cap mr-2"></i>Education</button>
      <button type="button" class="tab-btn" data-tab-target="#skills"><i class="fas fa-lightbulb mr-2"></i>Skills & Interests</button>
      <button type="button" class="tab-btn" data-tab-target="#activity"><i class="fas fa-chart-line mr-2"></i>Activity</button>
    </div>

    <!-- Content Tabs -->
    <div id="basic-info" class="tab-content active">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
        <div class="md:col-span-1">
          <h3 class="text-xl md:text-2xl font-semibold text-slate-800">Personal Details</h3>
          <p class="text-slate-500 mt-1 text-sm md:text-base">Update your personal information.</p>
        </div>
        <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6">
          <div class="sm:col-span-2 flex items-center gap-4">
            <img id="image-preview" src="uploads/<?php echo htmlspecialchars($user['profile_picture'] ?? 'default.png'); ?>" class="w-16 h-16 sm:w-20 sm:h-20 md:w-24 md:h-24 rounded-full object-cover border transition-shadow">
            <input type="file" id="profile_picture_input" name="profile_picture" class="form-input">
          </div>
          <div><label class="form-label">Full Name</label><div class="input-icon-wrapper"><i class="fas fa-user form-icon"></i><input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" class="form-input form-input-with-icon"></div></div>
          <div><label class="form-label">Username</label><div class="input-icon-wrapper"><i class="fas fa-at form-icon"></i><input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" class="form-input form-input-with-icon"></div></div>
          <div><label class="form-label">Email</label><div class="input-icon-wrapper"><i class="fas fa-envelope form-icon"></i><input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" class="form-input form-input-with-icon"></div></div>
          <div><label class="form-label">Phone</label><div class="input-icon-wrapper"><i class="fas fa-phone form-icon"></i><input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" class="form-input form-input-with-icon"></div></div>
          <div><label class="form-label">Date of Birth</label><input type="date" name="dob" value="<?php echo htmlspecialchars($user['dob']); ?>" class="form-input"></div>
          <div><label class="form-label">Gender</label>
            <select name="gender" class="form-input">
              <option value="" disabled <?php if(empty($user['gender'])) echo 'selected'; ?>>Select Gender</option>
              <option value="Male" <?php if($user['gender']=='Male') echo 'selected'; ?>>Male</option>
              <option value="Female" <?php if($user['gender']=='Female') echo 'selected'; ?>>Female</option>
              <option value="Other" <?php if($user['gender']=='Other') echo 'selected'; ?>>Other</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- Education Tab -->
    <div id="education" class="tab-content">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
        <div class="md:col-span-1">
          <h3 class="text-xl md:text-2xl font-semibold text-slate-800">Academic Progress</h3>
          <p class="text-slate-500 mt-1 text-sm md:text-base">Manage your academic info.</p>
        </div>
        <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6">
          <div><label class="form-label">Current Course</label><input type="text" name="current_course" value="<?php echo htmlspecialchars($user['current_course']); ?>" class="form-input"></div>
          <div><label class="form-label">Enrolled Classes</label><input type="text" name="enrolled_classes" value="<?php echo htmlspecialchars($user['enrolled_classes']); ?>" class="form-input"></div>
          <div class="sm:col-span-2"><label class="form-label">Completed Courses</label><textarea name="completed_courses" rows="3" class="form-input"><?php echo htmlspecialchars($user['completed_courses']); ?></textarea></div>
          <div class="sm:col-span-2"><label class="form-label">Grades</label><textarea name="grades" rows="3" class="form-input"><?php echo htmlspecialchars($user['grades']); ?></textarea></div>
        </div>
      </div>
    </div>

    <!-- Skills Tab -->
    <div id="skills" class="tab-content">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
        <div class="md:col-span-1">
          <h3 class="text-xl md:text-2xl font-semibold text-slate-800">Your Expertise</h3>
          <p class="text-slate-500 mt-1 text-sm md:text-base">Showcase your skills.</p>
        </div>
        <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6">
          <div><label class="form-label">Subjects of Interest</label><input type="text" name="interests" value="<?php echo htmlspecialchars($user['interests']); ?>" class="form-input"></div>
          <div><label class="form-label">Skills</label><input type="text" name="skills" value="<?php echo htmlspecialchars($user['skills']); ?>" class="form-input"></div>
          <div class="sm:col-span-2"><label class="form-label">Certifications</label><textarea name="certifications" rows="3" class="form-input"><?php echo htmlspecialchars($user['certifications']); ?></textarea></div>
        </div>
      </div>
    </div>

    <!-- Activity Tab -->
    <div id="activity" class="tab-content">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
        <div class="md:col-span-1">
          <h3 class="text-xl md:text-2xl font-semibold text-slate-800">Your Activity</h3>
        </div>
        <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6">
          <div class="bg-slate-100 p-4 rounded-lg shadow-sm">
            <label class="text-sm text-slate-500">Last Login</label>
            <p class="text-lg font-semibold text-slate-700"><?php echo $user['last_login'] ? date('F j, Y, g:i a', strtotime($user['last_login'])) : 'Never'; ?></p>
          </div>
          <div class="bg-slate-100 p-4 rounded-lg shadow-sm">
            <label class="text-sm text-slate-500">Profile Created</label>
            <p class="text-lg font-semibold text-slate-700"><?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
          </div>
          <div class="sm:col-span-2">
            <label class="form-label">Overall Progress</label>
            <div class="w-full bg-slate-200 rounded-full h-4">
              <div class="bg-teal-500 h-4 rounded-full text-xs font-medium text-white text-center leading-none" style="width: <?php echo $user['progress'] ?? 0; ?>%"><?php echo $user['progress'] ?? 0; ?>%</div>
            </div>
          </div>
          <div class="sm:col-span-2"><label class="form-label">Achievements</label><p class="text-slate-600 p-3 bg-slate-100 rounded-md shadow-sm"><?php echo !empty($user['achievements']) ? htmlspecialchars($user['achievements']) : 'No achievements yet.'; ?></p></div>
        </div>
      </div>
    </div>

    <!-- Submit -->
    <div class="mt-8 pt-6 border-t border-slate-200 text-right">
      <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-3 px-8 rounded-lg transition duration-300 shadow-md">Save Changes</button>
    </div>
  </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // Handle tab switching with persistence and accessibility
  const tabs = document.querySelectorAll('.tab-btn');
  const tabContents = document.querySelectorAll('.tab-content');

  // Restore last active tab from localStorage
  const activeTabKey = localStorage.getItem('activeTab');
  if (activeTabKey) {
    const lastActiveTab = document.querySelector(activeTabKey);
    const lastActiveButton = Array.from(tabs).find(tab => tab.dataset.tabTarget === activeTabKey);
    if (lastActiveTab && lastActiveButton) {
      tabs.forEach(t => t.classList.remove('active'));
      tabContents.forEach(tc => tc.classList.remove('active'));
      lastActiveButton.classList.add('active');
      lastActiveTab.classList.add('active');
      lastActiveButton.setAttribute('aria-selected', 'true');
      tabs.forEach(t => t !== lastActiveButton ? t.setAttribute('aria-selected', 'false') : null);
    }
  }

  tabs.forEach(tab => {
    tab.setAttribute('role', 'tab');  // Ensure accessibility
    tab.addEventListener('click', () => {
      const target = document.querySelector(tab.dataset.tabTarget);
      if (target) {
        tabs.forEach(t => {
          t.classList.remove('active');
          t.setAttribute('aria-selected', 'false');
        });
        tabContents.forEach(tc => tc.classList.remove('active'));
        tab.classList.add('active');
        target.classList.add('active');
        tab.setAttribute('aria-selected', 'true');
        localStorage.setItem('activeTab', tab.dataset.tabTarget);  // Save the active tab
      }
    });
  });

  // Handle image preview
  const imageInput = document.getElementById('profile_picture_input');
  const imagePreview = document.getElementById('image-preview');
  if (imageInput && imagePreview) {
    imageInput.addEventListener('change', function() {
      if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
          imagePreview.src = e.target.result;  // Update preview image
        };
        reader.readAsDataURL(this.files[0]);
      }
    });
  }

  // Handle form submission confirmation
  const form = document.getElementById('profileForm');
  if (form) {
    form.addEventListener('submit', function(event) {
      if (!confirm('Are you sure you want to save your changes? This will update your profile.')) {
        event.preventDefault();  // Cancel submission if user cancels
      }
    });
  }
});

</script>
<?php $conn->close(); ?>
</body>
</html>



