<?php
/**
 * File: includes/footer.php
 * Purpose: Common reusable HTML footer for all four user roles.
 *
 * Optional variable that a calling page can set before including this file:
 * - $extraJs (string) Path to a role-specific JavaScript file.
 */
?>
    </main>

    <footer class="site-footer">
        <div class="footer-container">
            <p>&copy; <?php echo date('Y'); ?> Clothing Brand Management System. All rights reserved.</p>
        </div>
    </footer>

    <script src="/ClothingBrandManagementSystem/assets/common/js/common.js"></script>
    <?php if (isset($extraJs) && !empty($extraJs)): ?>
        <script src="<?php echo e($extraJs); ?>"></script>
    <?php endif; ?>
</body>
</html>
