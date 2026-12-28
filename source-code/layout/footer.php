</div>



<footer class="text-center mt-5 mb-3 text-muted">
    © <?= date('Y'); ?> Sistem Perpustakaan Terdistribusi
</footer>

<script>
function toggleDark(){
    document.body.classList.toggle("dark");
    localStorage.setItem("darkMode",
        document.body.classList.contains("dark")
    );
}

if(localStorage.getItem("darkMode") === "true"){
    document.body.classList.add("dark");
}
</script>

<!-- Bootstrap Bundle JS (include Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
