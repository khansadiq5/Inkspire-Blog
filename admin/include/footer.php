        </div>
        <footer style="padding: 20px 30px; text-align: center; border-top: 1px solid var(--border-color); color: var(--text-light); font-size: 14px; background: var(--bg-light); margin-top: auto;">
            &copy; <?= date('Y') ?> Inkspire Admin Panel. All Rights Reserved.
        </footer>
    </main>
</div>

<script>
    document.getElementById('sidebar-toggle').addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('show');
        if (document.getElementById('sidebar-overlay')) {
            document.getElementById('sidebar-overlay').classList.toggle('show');
        }
    });

    if (document.getElementById('sidebar-overlay')) {
        document.getElementById('sidebar-overlay').addEventListener('click', function() {
            document.getElementById('sidebar').classList.remove('show');
            this.classList.remove('show');
        });
    }
</script>
</body>
</html>
