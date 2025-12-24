</main>
<footer class="footer">
  <div>© <?php echo date('Y'); ?> FixIt Depot. All rights reserved.</div>
  <div style="margin-top:0.3rem; font-size:0.8rem;">Premium OEM & aftermarket car spare parts with fast nationwide shipping.</div>
</footer>
</div>
<script src="assets.js"></script>
<script>
// Simple entry message animation
window.addEventListener('load', () => {
  const msg = document.createElement('div');
  msg.textContent = 'Welcome to FixIt Depot – keeping your ride on the road.';
  msg.style.position = 'fixed';
  msg.style.left = '50%';
  msg.style.top = '18px';
  msg.style.transform = 'translateX(-50%)';
  msg.style.background = 'rgba(5,7,10,0.96)';
  msg.style.border = '1px solid rgba(255,255,255,0.12)';
  msg.style.borderRadius = '999px';
  msg.style.padding = '0.5rem 1rem';
  msg.style.fontSize = '0.85rem';
  msg.style.zIndex = '1000';
  msg.style.color = '#e5e9f0';
  msg.style.boxShadow = '0 12px 30px rgba(0,0,0,0.7)';
  msg.style.opacity = '0';
  msg.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
  document.body.appendChild(msg);
  requestAnimationFrame(() => {
    msg.style.opacity = '1';
    msg.style.transform = 'translate(-50%, 0)';
  });
  setTimeout(() => {
    msg.style.opacity = '0';
    msg.style.transform = 'translate(-50%, -12px)';
    setTimeout(() => msg.remove(), 500);
  }, 2600);
});
</script>
</body>
</html>
