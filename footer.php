        </div> <!-- end main-content padding -->
    </div> <!-- end main-content -->
</div> <!-- end admin-wrapper -->
<script>
    // Simple active sidebar highlight from URL hash (optional)
    document.querySelectorAll('.sidebar-menu a').forEach(link => {
        if(link.getAttribute('href') === window.location.pathname.split('/').pop()) {
            link.parentElement.classList.add('active');
        }
    });
</script>
</body>
</html>