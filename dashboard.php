<?php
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
$stmt->close();
$conn->close();

// --- CALCULATE DATA FOR THE DASHBOARD ---
$enrolled_classes = array_filter(explode(',', $user['enrolled_classes']));
$completed_courses = array_filter(explode(',', $user['completed_courses']));
$skills = array_filter(explode(',', $user['skills']));
$achievements = array_filter(explode(',', $user['achievements']));

$enrolled_count = count($enrolled_classes);
$completed_count = count($completed_courses);
$skills_count = count($skills);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg" href="image/al.svg">
    <title>Dashboard - Zeduca</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc; /* light gray-blue */
            color: #0f172a; /* slate-900 */
        }

        /* --- Lighter Dashboard Theme --- */
        .dashboard-section {
            background-color: #ffffff;
            padding: 1.5rem;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 10px rgba(13, 148, 136, 0.08);
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.5rem;
        }

        .dashboard-kpi-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 1.25rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .dashboard-kpi-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(13, 148, 136, 0.15);
        }

        .kpi-icon {
            border-radius: 9999px;
            width: 3rem;
            height: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .kpi-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: #0f172a;
        }

        .kpi-label {
            font-size: 0.875rem;
            color: #64748b;
        }

        .course-progress-item {
            background-color: #f1f5f9;
            padding: 1rem;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
        }

        .quick-link {
            background-color: #e2f5f3;
            color: #0f766e;
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: background-color 0.3s ease, transform 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .quick-link:hover {
            background-color: #99f6e4;
            transform: translateY(-2px);
        }

        .achievement-item {
            background-color: #f8fafc;
            padding: 0.75rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            font-size: 0.875rem;
            border: 1px solid #e2e8f0;
        }
        .achievement-item i {
            margin-right: 0.75rem;
            color: #eab308;
        }

        /* --- Hover & Accent Style --- */
        .prep-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .prep-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(13, 148, 136, 0.1);
            border-color: #14b8a6;
        }

        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -6px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #14b8a6;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        /* --- Responsive Tweaks --- */
        @media (max-width: 768px) {
            .kpi-value {
                font-size: 1.25rem;
            }
            .section-title {
                font-size: 1.1rem;
            }
            .dashboard-section {
                padding: 1rem;
            }
        }
    </style>
</head>

<body>
    <main class="container mx-auto p-4 md:p-8">
        <a href="main-page.php" class="text-teal-600 hover:text-teal-800 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to Home
        </a>

        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-slate-900">
                Welcome back, <?php echo htmlspecialchars(explode(' ', $user['full_name'])[0]); ?>!
            </h1>
            <p class="text-slate-500 mt-1">Here's a snapshot of your learning journey today.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Left Side -->
            <div class="lg:col-span-2 space-y-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="dashboard-kpi-card">
                        <div class="kpi-icon bg-teal-100 text-teal-600"><i class="fas fa-book-open"></i></div>
                        <div>
                            <p class="kpi-value"><?php echo $enrolled_count; ?></p>
                            <p class="kpi-label">Courses in Progress</p>
                        </div>
                    </div>

                    <div class="dashboard-kpi-card">
                        <div class="kpi-icon bg-yellow-100 text-yellow-600"><i class="fas fa-check-double"></i></div>
                        <div>
                            <p class="kpi-value"><?php echo $completed_count; ?></p>
                            <p class="kpi-label">Courses Completed</p>
                        </div>
                    </div>

                    <div class="dashboard-kpi-card">
                        <div class="kpi-icon bg-sky-100 text-sky-600"><i class="fas fa-cogs"></i></div>
                        <div>
                            <p class="kpi-value"><?php echo $skills_count; ?></p>
                            <p class="kpi-label">Skills Acquired</p>
                        </div>
                    </div>
                </div>

                <div class="dashboard-section">
                    <h2 class="section-title">Continue Learning</h2>
                    <div class="space-y-4 mt-4">
                        <?php if($enrolled_count > 0): ?>
                            <?php foreach($enrolled_classes as $class): ?>
                            <div class="course-progress-item">
                                <i class="fas fa-laptop-code text-teal-600 text-2xl"></i>
                                <div class="flex-grow mx-4">
                                    <p class="font-bold text-slate-900"><?php echo htmlspecialchars(trim($class)); ?></p>
                                    <div class="w-full bg-slate-200 rounded-full h-2 mt-1">
                                        <div class="bg-teal-500 h-2 rounded-full" style="width: <?php echo rand(30, 90); ?>%"></div>
                                    </div>
                                </div>
                                <a href="#" class="bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2 px-4 rounded-lg text-sm transition">Resume</a>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-slate-500 text-center py-8">You are not enrolled in any courses yet. 
                                <a href="main-page.php" class="text-teal-600 hover:underline">Explore Courses</a>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="dashboard-section">
                    <h2 class="section-title">Progress Over Time</h2>
                    <div id="progress-chart"></div>
                </div>
            </div>

            <!-- Right Side -->
            <div class="space-y-8">
                <div class="dashboard-section text-center">
                    <img src="uploads/<?php echo htmlspecialchars($user['profile_picture']); ?>" alt="Profile" class="w-24 h-24 rounded-full mx-auto border-4 border-teal-100 shadow-md">
                    <h3 class="text-xl font-bold mt-4 text-slate-900"><?php echo htmlspecialchars($user['full_name']); ?></h3>
                    <p class="text-slate-500">@<?php echo htmlspecialchars($user['username']); ?></p>
                    <div id="overall-progress-chart" class="my-4"></div>
                    <div class="flex justify-center space-x-2">
                        <a href="view_profile.php" class="quick-link"><i class="fas fa-user"></i> View Profile</a>
                        <a href="profile.php" class="quick-link"><i class="fas fa-cog"></i> Edit Profile</a>
                    </div>
                </div>

                <div class="dashboard-section">
                    <h2 class="section-title">Achievements</h2>
                    <div class="space-y-3 mt-4">
                        <?php if(!empty($achievements)): ?>
                            <?php foreach($achievements as $achievement): ?>
                                <div class="achievement-item"><i class="fas fa-trophy"></i><span><?php echo htmlspecialchars(trim($achievement)); ?></span></div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-slate-500 text-sm px-4">No achievements earned yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        // --- Overall Progress Donut Chart ---
        var progressOptions = {
            chart: { type: 'radialBar', height: 220, sparkline: { enabled: true } },
            series: [<?php echo $user['progress'] ?? 0; ?>],
            plotOptions: {
                radialBar: {
                    hollow: { size: '70%' },
                    track: { background: '#e2e8f0' },
                    dataLabels: {
                        name: { show: false },
                        value: {
                            offsetY: 10,
                            fontSize: '22px',
                            fontWeight: 'bold',
                            color: '#0f172a',
                            formatter: (val) => val + '%'
                        }
                    }
                }
            },
            labels: ['Progress'],
            colors: ['#14b8a6'],
            stroke: { lineCap: 'round' }
        };
        var progressChart = new ApexCharts(document.querySelector("#overall-progress-chart"), progressOptions);
        progressChart.render();

        // --- Progress Over Time Line Chart ---
        var timeOptions = {
            chart: { type: 'area', height: 250, toolbar: { show: false }, zoom: { enabled: false } },
            series: [{ name: 'Modules Completed', data: [10, 25, 30, 50, 45, 60, 75, 90] }],
            colors: ['#14b8a6'],
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 2 },
            grid: { show: true, borderColor: '#e2e8f0', strokeDashArray: 3 },
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
                labels: { style: { colors: '#64748b' } },
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: { labels: { style: { colors: '#64748b' } } },
            tooltip: { theme: 'light' },
            fill: { type: 'gradient', gradient: { opacityFrom: 0.5, opacityTo: 0.1 } }
        };
        var timeChart = new ApexCharts(document.querySelector("#progress-chart"), timeOptions);
        timeChart.render();
    });
    </script>
</body>
</html>
