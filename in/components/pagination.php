<?php
/**
 * Pagination Component
 * 
 * Required variables:
 * - $page: Current page
 * - $total_pages: Total pages
 * - $_GET: Query parameters for maintaining filters
 */

if ($total_pages <= 1) return;

// Build query string without page parameter
$query_params = $_GET;
unset($query_params['page']);
$query_string = http_build_query($query_params);
$base_url = '?' . ($query_string ? $query_string . '&' : '');
?>

<div class="pagination-container">
    <nav>
        <ul class="pagination">
            <!-- First Page -->
            <?php if ($page > 1): ?>
                <li>
                    <a href="<?php echo $base_url; ?>page=1" aria-label="First">
                        <i class="fas fa-angle-double-left"></i>
                    </a>
                </li>
            <?php endif; ?>
            
            <!-- Previous Page -->
            <?php if ($page > 1): ?>
                <li>
                    <a href="<?php echo $base_url; ?>page=<?php echo ($page - 1); ?>" aria-label="Previous">
                        <i class="fas fa-angle-left"></i>
                    </a>
                </li>
            <?php endif; ?>
            
            <!-- Page Numbers -->
            <?php
            $start = max(1, $page - 2);
            $end = min($total_pages, $page + 2);
            
            for ($i = $start; $i <= $end; $i++):
            ?>
                <li class="<?php echo $i == $page ? 'active' : ''; ?>">
                    <a href="<?php echo $base_url; ?>page=<?php echo $i; ?>">
                        <?php echo $i; ?>
                    </a>
                </li>
            <?php endfor; ?>
            
            <!-- Next Page -->
            <?php if ($page < $total_pages): ?>
                <li>
                    <a href="<?php echo $base_url; ?>page=<?php echo ($page + 1); ?>" aria-label="Next">
                        <i class="fas fa-angle-right"></i>
                    </a>
                </li>
            <?php endif; ?>
            
            <!-- Last Page -->
            <?php if ($page < $total_pages): ?>
                <li>
                    <a href="<?php echo $base_url; ?>page=<?php echo $total_pages; ?>" aria-label="Last">
                        <i class="fas fa-angle-double-right"></i>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
    
    <div class="pagination-info">
        Trang <?php echo $page; ?> / <?php echo $total_pages; ?>
    </div>
</div>

<style>
.pagination-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
    margin: 40px 0;
}

.pagination {
    display: flex;
    list-style: none;
    padding: 0;
    margin: 0;
    gap: 8px;
}

.pagination li a {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 40px;
    padding: 0 12px;
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6) 0%, rgba(91, 33, 182, 0.3) 100%);
    border: 2px solid rgba(124, 58, 237, 0.3);
    border-radius: 10px;
    color: var(--text-light);
    text-decoration: none;
    transition: all 0.3s;
    font-weight: 600;
    backdrop-filter: blur(10px);
}

.pagination li a:hover {
    background: linear-gradient(135deg, var(--primary-purple) 0%, var(--galaxy-pink) 100%);
    border-color: var(--light-purple);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(124, 58, 237, 0.4);
}

.pagination li.active a {
    background: linear-gradient(135deg, var(--primary-purple) 0%, var(--galaxy-pink) 100%);
    border-color: var(--light-purple);
    box-shadow: 0 5px 15px rgba(124, 58, 237, 0.5);
    pointer-events: none;
}

.pagination-info {
    color: var(--text-muted);
    font-size: 14px;
    padding: 8px 20px;
    background: rgba(30, 27, 75, 0.4);
    border-radius: 20px;
    border: 1px solid rgba(124, 58, 237, 0.2);
}

@media (max-width: 768px) {
    .pagination li a {
        min-width: 35px;
        height: 35px;
        font-size: 14px;
    }
}
</style>
