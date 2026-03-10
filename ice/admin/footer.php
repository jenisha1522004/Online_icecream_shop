<footer class="admin-footer">
  <div class="footer-left">
    <p>&copy; <?php echo date('Y'); ?> Sweet Scoops. All rights reserved.</p>
  </div>
  <div class="footer-right">
    <a href="../index.php" target="_blank">View Store</a>
    <span>|</span>
    <a href="reports.php">Reports</a>
    <span>|</span>
    <a href="../logout.php">Logout</a>
  </div>
</footer>

<style>
.admin-footer {
    gap: 5rem;
  display: flex;
  justify-content: center;
  align-items: center;
  background: #ff6b81;
  color: #fff;
  padding: 15px 30px;
  font-family: 'Poppins', Arial, sans-serif;
  margin-top: 40px;
  flex-wrap: wrap;
}
.admin-footer p {
  margin: 0;
  font-size: 0.9rem;
}
.footer-right {
  display: flex;
  align-items: center;
  gap: 10px;
}
.footer-right a {
  color: #fff;
  text-decoration: none;
  font-size: 0.9rem;
  transition: color 0.3s ease;
}
.footer-right a:hover {
  color: #ffe5ec;
}
.footer-right span {
  color: rgba(255,255,255,0.6);
}
@media(max-width: 576px) {
  .admin-footer {
    flex-direction: column;
    text-align: center;
    gap: 8px;
  }
}
</style>
