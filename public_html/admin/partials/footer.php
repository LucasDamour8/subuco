</main><!-- /.page-body -->
</div><!-- /.main-col -->

</div><!-- /.admin-shell -->

<footer style="
    text-align: center;
    padding: 16px 30px;
    font-size: 12px;
    color: var(--text-light);
    background: var(--bg-card);
    border-top: 1px solid var(--border);
    margin-left: var(--sidebar-w);
    transition: margin-left 0.3s ease;
" id="siteFooter">
    &copy; <?= date('Y') ?> <strong style="color: var(--green);">Subuco Retreat</strong> &mdash; Management Panel
</footer>

<script>
/* ── Dropdown toggle ── */
function toggleDropdown() {
    document.getElementById('userDropdown').classList.toggle('open');
}
window.addEventListener('click', function(e) {
    const dd  = document.getElementById('userDropdown');
    const btn = dd ? dd.previousElementSibling : null;
    if (dd && btn && !btn.contains(e.target) && !dd.contains(e.target)) {
        dd.classList.remove('open');
    }
});

/* ── Sync footer margin with sidebar ── */
function syncFooter() {
    const sidebar  = document.getElementById('sidebar');
    const footer   = document.getElementById('siteFooter');
    if (!footer) return;
    if (window.innerWidth <= 768) {
        footer.style.marginLeft = '0';
    } else {
        footer.style.marginLeft = sidebar.classList.contains('hidden') ? '0' : 'var(--sidebar-w)';
    }
}
document.addEventListener('DOMContentLoaded', syncFooter);
document.getElementById('sidebar') && document.getElementById('sidebar').addEventListener('transitionend', syncFooter);
window.addEventListener('resize', syncFooter);
</script>
</body>
</html>