document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebar-toggle');

    // Toggle sidebar on mobile
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
    }

    // Fetch data and populate the dashboard
    fetch('api/get_dashboard_data.php')
        .then(response => {
            if (!response.ok) {
                if (response.status === 401) window.location.href = 'login.php';
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            populateProfile(data.userInfo);
            populateCourses(data.education);
            createCourseProgressChart(data.education.progress || []);
            createSkillsRadarChart(data.skills.skills || []);
        })
        .catch(error => {
            console.error('Error fetching dashboard data:', error);
            // Optionally show an error message on the page
        });
});

function populateProfile(userInfo) {
    document.getElementById('user-avatar').src = userInfo.profilePicture || 'uploads/default-avatar.png';
    document.getElementById('user-fullname').textContent = userInfo.fullName || 'N/A';
    document.getElementById('user-username').textContent = `@${userInfo.username}` || 'N/A';
    document.getElementById('user-email').textContent = userInfo.email || 'N/A';
}

function populateCourses(educationInfo) {
    const enrolledList = document.getElementById('enrolled-courses-list');
    enrolledList.innerHTML = '';
    const courses = educationInfo.enrolledClasses || [];

    if (courses.length > 0) {
        courses.forEach(course => {
            const li = document.createElement('li');
            li.className = 'flex items-center justify-between bg-gray-700/50 p-3 rounded-lg';
            li.innerHTML = `<span class="text-gray-300">${course}</span><a href="#" class="text-indigo-400 hover:underline text-sm font-semibold">Go to Course &rarr;</a>`;
            enrolledList.appendChild(li);
        });
    } else {
        enrolledList.innerHTML = '<p class="text-gray-400">You are not enrolled in any courses yet.</p>';
    }
}

function createCourseProgressChart(progressData) {
    const ctx = document.getElementById('courseProgressChart').getContext('2d');
    const labels = progressData.map(p => p.name);
    const data = progressData.map(p => p.percentage);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Course Progress (%)',
                data: data,
                backgroundColor: 'rgba(79, 70, 229, 0.8)',
                borderColor: 'rgba(99, 102, 241, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true, max: 100 } },
            plugins: { legend: { display: false } }
        }
    });
}

function createSkillsRadarChart(skillsData) {
    const ctx = document.getElementById('skillsRadarChart').getContext('2d');
    const labels = skillsData.map(s => s.name);
    const data = skillsData.map(s => s.level);

    new Chart(ctx, {
        type: 'radar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Skill Level',
                data: data,
                backgroundColor: 'rgba(79, 70, 229, 0.2)',
                borderColor: 'rgba(99, 102, 241, 1)',
                pointBackgroundColor: 'rgba(99, 102, 241, 1)',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: 'rgba(99, 102, 241, 1)'
            }]
        },
        options: {
            responsive: true,
            scales: { r: { beginAtZero: true, max: 100 } },
            plugins: { legend: { display: false } }
        }
    });
}