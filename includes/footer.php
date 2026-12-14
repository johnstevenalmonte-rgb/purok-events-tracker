</main>

<footer class="site-footer">
    <div class="footer-inner">
        <span>&copy; <?= date('Y') ?> Purok Events &amp; Budget Tracker</span>
        <span>Barangay / Purok Portal</span>
    </div>
</footer>

<!-- Delete confirmation modal (handled by assets/js/app.js) -->
<div class="modal-backdrop" id="deleteModal" aria-hidden="true">
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="modal-icon">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path><path d="M10 11v6M14 11v6"></path><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path></svg>
        </div>
        <h3 id="modalTitle">Delete Purok Event?</h3>
        <p id="modalMessage"></p>
        <div class="modal-actions">
            <button type="button" class="btn btn-light" id="cancelDeleteBtn">Cancel</button>
            <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Yes, Delete</button>
        </div>
    </div>
</div>

<script src="assets/js/app.js"></script>
</body>
</html>
