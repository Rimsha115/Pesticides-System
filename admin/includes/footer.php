 </div>

    <script>
        const sidebarToggle = document.getElementById('sidebarToggle');
        const dashboardWrapper = document.querySelector('.dashboard-wrapper');

        if (sidebarToggle && dashboardWrapper) {
            sidebarToggle.addEventListener('click', function () {

                dashboardWrapper.classList.toggle('sidebar-collapsed');

                const isCollapsed = dashboardWrapper.classList.contains('sidebar-collapsed');

                sidebarToggle.setAttribute(
                    'aria-label',
                    isCollapsed ? 'Expand sidebar' : 'Collapse sidebar'
                );

                sidebarToggle.setAttribute(
                    'title',
                    isCollapsed ? 'Expand sidebar' : 'Collapse sidebar'
                );
            });
        }
    </script>

</body>
</html>