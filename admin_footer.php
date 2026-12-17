    </div><!-- /content-wrap -->
</div><!-- /main -->

<script>
function toggleAdminTheme() {
    var cur = document.documentElement.getAttribute('data-theme') || 'dark';
    var next = (cur === 'dark') ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    localStorage.setItem('qwiksy_theme', next);
}
</script>
</body>
</html>
