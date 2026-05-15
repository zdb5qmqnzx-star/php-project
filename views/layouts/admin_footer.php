            <?php if (isset($_SESSION['success'])): ?>
                <div class="toast toast-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="toast toast-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            
            <?php if (isset($pageContent)) echo $pageContent; ?>
        </div>
    </main>
</div>
<script src="http://localhost/projetphp/assets/js/main.js"></script>
<script>
function showModal(type, id = null) {
    const modal = document.getElementById(type + '-modal');
    if (modal) modal.style.display = 'block';
}
function closeModal(type) {
    const modal = document.getElementById(type + '-modal');
    if (modal) modal.style.display = 'none';
}
function editItem(type, id) {
    showModal(type, id);
}
document.querySelectorAll('.tab-btn')?.forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        this.classList.add('active');
        document.getElementById(this.dataset.tab).classList.add('active');
    });
});
</script>

<style>
.modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 9999;
    align-items: center;
    justify-content: center;
}
.modal-overlay.active {
    display: flex;
}
.modal-content {
    background: white;
    padding: 30px;
    border-radius: 16px;
    max-width: 500px;
    width: 90%;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}
.modal-content h2 {
    margin: 0 0 24px 0;
    color: var(--navy);
    font-size: 1.5rem;
}
.modal-close {
    float: right;
    font-size: 1.5rem;
    cursor: pointer;
    color: #999;
    background: none;
    border: none;
}
.modal-close:hover {
    color: var(--terracotta);
}
</style>
</body>
</html>
