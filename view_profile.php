<?php
// dashboard.php
session_start();
require 'php/db_connect.php';

// If user is not logged in, redirect to login page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user data from the database
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    // Handle case where user is not found, maybe log them out
    session_destroy();
    header('Location: login.php');
    exit();
}

$stmt->close();
$conn->close();

// Helper function to display data or a fallback message
function display_data($data, $fallback = 'Not provided') {
    echo !empty($data) ? htmlspecialchars($data) : "<span class='text-slate-500 italic'>$fallback</span>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg" href="image/al.svg">
    <title><?php echo htmlspecialchars($user['full_name']); ?>'s Dashboard - Zeduca</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .profile-avatar-glow {
            box-shadow: 0 0 25px rgba(20, 184, 166, 0.5);
        }
        /* New Stat Card Styling */
        .stat-card {
            background-color: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0; /* slate-200 */
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.08);
            border-color: #14b8a6; /* teal-500 */
        }
        /* Faint background icon for stat cards */
        .stat-icon-bg {
            position: absolute;
            right: -20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 6rem; /* 96px */
            color: #f1f5f9; /* slate-100 */
            z-index: 0;
            transition: color 0.3s ease;
        }
        .stat-card:hover .stat-icon-bg {
            color: #ccfbf1; /* teal-100 */
        }
        .stat-title {
            font-weight: 600;
            color: #475569; /* slate-600 */
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            position: relative;
            z-index: 1;
        }
        .stat-title i {
            color: #14b8a6; /* teal-500 */
            margin-right: 0.75rem;
        }
        .stat-value {
            font-size: 2.25rem; /* text-4xl */
            font-weight: 700;
            color: #0f172a; /* slate-900 */
            position: relative;
            z-index: 1;
        }
        .info-section {
            background-color: white;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            transition: box-shadow 0.3s ease;
        }
        .info-section:hover {
            box-shadow: 0 7px 10px -2px rgba(0,0,0,0.06);
        }
        .section-title {
            font-size: 1.25rem; /* text-xl */
            font-weight: 700;
            color: #0f172a;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            background-color: #f8fafc; /* slate-50 */
            border-top-left-radius: 0.75rem;
            border-top-right-radius: 0.75rem;
        }
        .section-title i {
            color: #14b8a6;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 1.5rem;
            padding: 1.5rem;
        }
        @media (min-width: 768px) {
            .info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        .info-item {
            color: #334155; /* slate-700 */
            font-size: 1rem; /* Added for consistency */
        }
        /* Enhanced label style for better visual hierarchy */
        .info-label {
            display: block;
            font-weight: 600;
            color: #64748b; /* slate-500 */
            margin-bottom: 0.25rem;
            font-size: 0.75rem; /* text-xs */
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .skill-tag {
            background-color: #f1f5f9; /* slate-100 */
            color: #334155; /* slate-700 */
            font-size: 0.875rem;
            font-weight: 500;
            padding: 0.35rem 0.85rem;
            border-radius: 9999px;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .skill-tag:hover {
            background-color: #e2e8f0; /* slate-200 */
            color: #1e293b; /* slate-800 */
        }
        .progress-bar-bg {
            background-color: #e2e8f0; /* slate-200 */
        }
        .progress-bar-fill {
            background-color: #14b8a6; /* teal-500 */
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100 text-slate-700 font-[Poppins]">
    
    <div class="container mx-auto p-4 sm:p-6 md:p-8 max-w-7xl">
        
        <div class="flex justify-between items-center mb-6 md:mb-8">
            <a href="main-page.php" class="text-teal-600 hover:text-teal-700 transition-colors text-sm md:text-base font-semibold flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Back to Home
            </a>
            <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-300 shadow-sm hover:shadow-md text-sm md:text-base flex items-center">
                <i class="fas fa-sign-out-alt mr-2"></i>Logout
            </a>
        </div>

        <?php if(isset($_GET['success']) && $_GET['success'] === 'updated'): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded-lg relative mb-6 shadow-md" role="alert">
                <strong class="font-bold flex items-center"><i class="fas fa-check-circle mr-2"></i>Success!</strong>
                <span class="block sm:inline mt-1">Your profile has been updated successfully.</span>
            </div>
        <?php endif; ?>

        <div class="profile-card bg-white rounded-xl shadow-lg p-6 md:p-8 md:flex md:items-center md:space-x-8 border border-slate-200/80">
            <div class="flex-shrink-0 mb-6 md:mb-0 text-center">
                <img src="uploads/<?php echo htmlspecialchars($user['profile_picture'] ?? 'default.png'); ?>" alt="Profile Picture" class="w-32 h-32 md:w-40 md:h-40 rounded-full object-cover mx-auto border-4 border-teal-500 shadow-md profile-avatar-glow">
            </div>
            <div class="flex-grow">
                <div class="flex flex-col md:flex-row justify-between items-center mb-4 text-center md:text-left">
                    <div class="mb-4 md:mb-0">
                        <h1 class="text-3xl md:text-4xl font-bold text-slate-900"><?php display_data($user['full_name'], 'User Name'); ?></h1>
                        <p class="text-lg text-slate-500 mt-1">@<?php echo htmlspecialchars($user['username']); ?></p>
                    </div>
                    <a href="profile.php" class="bg-teal-500 hover:bg-teal-600 text-white font-bold py-3 px-6 rounded-lg transition duration-300 shadow-md hover:shadow-lg w-full md:w-auto flex items-center justify-center">
                        <i class="fas fa-pencil-alt mr-2"></i>Edit Profile
                    </a>
                </div>
                <div class="text-slate-600 space-y-3 text-center md:text-left border-t border-slate-200 md:border-t-0 pt-4 md:pt-0">
                    <p class="flex items-center justify-center md:justify-start"><i class="fas fa-envelope fa-fw w-6 text-center mr-2 text-teal-500"></i><?php display_data($user['email']); ?></p>
                    <p class="flex items-center justify-center md:justify-start"><i class="fas fa-phone fa-fw w-6 text-center mr-2 text-teal-500"></i><?php display_data($user['phone']); ?></p>
                    <p class="flex items-center justify-center md:justify-start"><i class="fas fa-birthday-cake fa-fw w-6 text-center mr-2 text-teal-500"></i>Born on <?php echo $user['dob'] ? date('F j, Y', strtotime($user['dob'])) : "<span class='text-slate-500 italic'>Not provided</span>"; ?></p>
                </div>
            </div>
        </div>

        <div class="my-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="stat-card">
                <i class="fas fa-chart-line stat-icon-bg"></i>
                <h3 class="stat-title"><i class="fas fa-tasks"></i>Overall Progress</h3>
                <p class="stat-value"><?php echo $user['progress'] ?? 0; ?>%</p>
                <div class="w-full progress-bar-bg rounded-full h-2.5 mt-2">
                    <div class="progress-bar-fill h-2.5 rounded-full" style="width: <?php echo $user['progress'] ?? 0; ?>%"></div>
                </div>
            </div>
            <div class="stat-card">
                 <i class="fas fa-award stat-icon-bg"></i>
                <h3 class="stat-title"><i class="fas fa-check-double"></i>Courses Completed</h3>
                <p class="stat-value"><?php echo !empty($user['completed_courses']) ? count(array_filter(explode(',', $user['completed_courses']))) : 0; ?></p>
            </div>
            <div class="stat-card">
                <i class="fas fa-history stat-icon-bg"></i>
                <h3 class="stat-title"><i class="fas fa-clock"></i>Last Login</h3>
                <p class="stat-value text-2xl"><?php echo $user['last_login'] ? date('M j, Y', strtotime($user['last_login'])) : 'Never'; ?></p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 lg:gap-8">
            <div class="info-section lg:col-span-3">
                <h2 class="section-title"><i class="fas fa-graduation-cap mr-3"></i>Education</h2>
                <div class="info-grid">
                    <div class="info-item"><label class="info-label">Current Course</label><?php display_data($user['current_course']); ?></div>
                    <div class="info-item"><label class="info-label">Enrolled Classes</label><?php display_data($user['enrolled_classes']); ?></div>
                    <div class="info-item col-span-1 md:col-span-2"><label class="info-label">Completed Courses</label><?php display_data($user['completed_courses']); ?></div>
                    <div class="info-item col-span-1 md:col-span-2"><label class="info-label">Grades / Marks</label><?php display_data($user['grades']); ?></div>
                </div>
            </div>

            <div class="info-section lg:col-span-2">
                <h2 class="section-title"><i class="fas fa-lightbulb mr-3"></i>Skills & Interests</h2>
                <div class="p-6 space-y-6">
                    <div>
                        <h3 class="info-label mb-3 text-base text-slate-700 font-bold uppercase">Skills</h3>
                        <div class="flex flex-wrap gap-2">
                            <?php if(!empty($user['skills'])): foreach(explode(',', $user['skills']) as $skill): ?>
                                <span class="skill-tag"><?php echo htmlspecialchars(trim($skill)); ?></span>
                            <?php endforeach; else: echo "<span class='text-slate-500 italic'>No skills listed.</span>"; endif; ?>
                        </div>
                    </div>
                    <div>
                        <h3 class="info-label mb-3 text-base text-slate-700 font-bold uppercase">Interests</h3>
                        <div class="flex flex-wrap gap-2">
                             <?php if(!empty($user['interests'])): foreach(explode(',', $user['interests']) as $interest): ?>
                                 <span class="skill-tag"><?php echo htmlspecialchars(trim($interest)); ?></span>
                             <?php endforeach; else: echo "<span class='text-slate-500 italic'>No interests listed.</span>"; endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>