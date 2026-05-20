document.addEventListener('DOMContentLoaded', async () => {
    if (window.location.pathname === '/dashboard' || window.location.pathname === '/') {
        await loadDashboard();
    }
});

async function loadDashboard() {
    try {
        const response = await fetch('/api/dashboard.php');
        const data = await response.json();

        if (data.error) {
            console.error(data.error);
            return;
        }

        // Update stats
        document.getElementById('stat-targets').textContent = data.stats.total_targets;
        document.getElementById('stat-engagement').textContent = data.stats.total_engagement.toLocaleString();
        document.getElementById('stat-top-qs').textContent = data.stats.top_post ? parseFloat(data.stats.top_post.quality_score).toFixed(2) : '-';
        document.getElementById('stat-revenue').textContent = '$' + data.stats.revenue.toFixed(2);

        // Update table
        const tableBody = document.getElementById('video-table-body');
        tableBody.innerHTML = '';

        data.latest_videos.forEach(video => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${video.platform.toUpperCase()}</td>
                <td>${video.target_value}</td>
                <td>${parseInt(video.views).toLocaleString()}</td>
                <td>${(parseFloat(video.engagement_rate) * 100).toFixed(2)}%</td>
                <td>${parseFloat(video.quality_score).toFixed(2)}</td>
                <td>${new Date(video.publish_time).toLocaleDateString()}</td>
            `;
            tableBody.appendChild(row);
        });

    } catch (err) {
        console.error('Failed to load dashboard data:', err);
    }
}
