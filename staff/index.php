<?php
require_once 'staff_layout.php';
startStaffLayout('Dashboard');

// Lấy database connection
try {
    $db = new Database();
    $conn = $db->connect();
    
    // Tổng đơn hàng
    $stmt = $conn->query("SELECT COUNT(*) as total FROM donhang");
    $total_orders = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    // Đơn hàng hôm nay
    $stmt = $conn->query("SELECT COUNT(*) as total FROM donhang WHERE DATE(NgayDat) = CURDATE()");
    $today_orders = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    // Doanh thu hôm nay
    $stmt = $conn->query("SELECT SUM(TongTien) as total FROM donhang WHERE DATE(NgayDat) = CURDATE() AND TrangThai = 'completed'");
    $today_revenue = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    // Đơn chờ xác nhận
    $stmt = $conn->query("SELECT COUNT(*) as total FROM donhang WHERE TrangThai = 'pending'");
    $pending_orders = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    // Đơn đã xác nhận
    $stmt = $conn->query("SELECT COUNT(*) as total FROM donhang WHERE TrangThai = 'confirmed'");
    $confirmed_orders = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    // Đơn đang giao
    $stmt = $conn->query("SELECT COUNT(*) as total FROM donhang WHERE TrangThai = 'shipping'");
    $shipping_orders = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    // Đơn hoàn thành
    $stmt = $conn->query("SELECT COUNT(*) as total FROM donhang WHERE TrangThai = 'completed'");
    $completed_orders = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    // Đơn đã hủy
    $stmt = $conn->query("SELECT COUNT(*) as total FROM donhang WHERE TrangThai = 'cancelled'");
    $cancelled_orders = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    // Dữ liệu cho biểu đồ trạng thái
    $orderStatus = [
        'pending' => $pending_orders,
        'confirmed' => $confirmed_orders,
        'shipping' => $shipping_orders,
        'completed' => $completed_orders,
        'cancelled' => $cancelled_orders
    ];
    
    // Đơn hàng mới nhất
    $stmt = $conn->query("SELECT 
        d.MaDonHang,
        d.TenNguoiNhan,
        d.TongTien,
        d.TrangThai,
        d.NgayDat,
        u.username,
        u.email
    FROM donhang d
    LEFT JOIN users u ON d.user_id = u.id
    ORDER BY d.NgayDat DESC
    LIMIT 10");
    $recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    $total_orders = 0;
    $today_orders = 0;
    $today_revenue = 0;
    $pending_orders = 0;
    $confirmed_orders = 0;
    $shipping_orders = 0;
    $completed_orders = 0;
    $cancelled_orders = 0;
    $recent_orders = [];
}

// Hàm hiển thị trạng thái
function getStatusBadge($status) {
    $badges = [
        'pending' => '<span class="badge badge-warning"><i class="fas fa-clock"></i> Chờ xác nhận</span>',
        'confirmed' => '<span class="badge badge-info"><i class="fas fa-check"></i> Đã xác nhận</span>',
        'shipping' => '<span class="badge badge-info"><i class="fas fa-truck"></i> Đang giao</span>',
        'completed' => '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Hoàn thành</span>',
        'cancelled' => '<span class="badge badge-danger"><i class="fas fa-times"></i> Đã hủy</span>'
    ];
    return $badges[$status] ?? $status;
}
?>

<!-- Main Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);">
            <i class="fas fa-shopping-bag"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo number_format($total_orders); ?></h3>
            <p>Đơn hàng</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo number_format($pending_orders); ?></h3>
            <p>Đơn chờ xử lý</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);">
            <i class="fas fa-calendar-day"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo number_format($today_orders); ?></h3>
            <p>Đơn hôm nay</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
            <i class="fas fa-hand-holding-usd"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo number_format($today_revenue); ?>đ</h3>
            <p>Doanh thu hôm nay</p>
        </div>
    </div>
</div>

<!-- Status Stats Row -->
<div class="stats-grid stats-grid-status">
    <div class="stat-card stat-card-status" style="border-left: 4px solid #f59e0b;">
        <div class="stat-status-content">
            <div class="stat-status-icon" style="color: #f59e0b;">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-status-info">
                <h4><?php echo number_format($pending_orders); ?></h4>
                <p>Chờ xử lý</p>
            </div>
        </div>
    </div>
    
    <div class="stat-card stat-card-status" style="border-left: 4px solid #3b82f6;">
        <div class="stat-status-content">
            <div class="stat-status-icon" style="color: #3b82f6;">
                <i class="fas fa-check"></i>
            </div>
            <div class="stat-status-info">
                <h4><?php echo number_format($confirmed_orders); ?></h4>
                <p>Đang xử lý</p>
            </div>
        </div>
    </div>
    
    <div class="stat-card stat-card-status" style="border-left: 4px solid #8b5cf6;">
        <div class="stat-status-content">
            <div class="stat-status-icon" style="color: #8b5cf6;">
                <i class="fas fa-truck"></i>
            </div>
            <div class="stat-status-info">
                <h4><?php echo number_format($shipping_orders); ?></h4>
                <p>Đang giao</p>
            </div>
        </div>
    </div>
    
    <div class="stat-card stat-card-status" style="border-left: 4px solid #10b981;">
        <div class="stat-status-content">
            <div class="stat-status-icon" style="color: #10b981;">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-status-info">
                <h4><?php echo number_format($completed_orders); ?></h4>
                <p>Hoàn thành</p>
            </div>
        </div>
    </div>
    
    <div class="stat-card stat-card-status" style="border-left: 4px solid #ef4444;">
        <div class="stat-status-content">
            <div class="stat-status-icon" style="color: #ef4444;">
                <i class="fas fa-times"></i>
            </div>
            <div class="stat-status-info">
                <h4><?php echo number_format($cancelled_orders); ?></h4>
                <p>Đã hủy</p>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <!-- Order Status Chart -->
    <div class="col-md-6">
        <div class="content-card">
            <h3><i class="fas fa-chart-pie"></i> Trạng thái đơn hàng</h3>
            <canvas id="orderStatusChart" style="max-height: 300px;"></canvas>
        </div>
    </div>
    
    <!-- Orders by Status Bar Chart -->
    <div class="col-md-6">
        <div class="content-card">
            <h3><i class="fas fa-chart-bar"></i> Thống kê theo trạng thái</h3>
            <canvas id="orderBarChart" style="max-height: 300px;"></canvas>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="content-card">
    <h3><i class="fas fa-shopping-cart"></i> Đơn hàng mới nhất</h3>
    
    <?php if (empty($recent_orders)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Không có đơn hàng nào cần xử lý.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Người nhận</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày đặt</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_orders as $order): ?>
                    <tr>
                        <td><strong>#<?php echo $order['MaDonHang']; ?></strong></td>
                        <td>
                            <?php echo htmlspecialchars($order['username'] ?? 'Khách'); ?><br>
                            <small class="text-muted"><?php echo htmlspecialchars($order['email'] ?? ''); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($order['TenNguoiNhan']); ?></td>
                        <td><strong><?php echo number_format($order['TongTien']); ?>đ</strong></td>
                        <td><?php echo getStatusBadge($order['TrangThai']); ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($order['NgayDat'])); ?></td>
                        <td>
                            <a href="orders.php?id=<?php echo $order['MaDonHang']; ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> Xem
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="text-center mt-3">
            <a href="orders.php" class="btn btn-primary">
                <i class="fas fa-list"></i> Xem tất cả đơn hàng
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Order Status Donut Chart
const orderStatusCtx = document.getElementById('orderStatusChart').getContext('2d');
const orderStatusChart = new Chart(orderStatusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Chờ xử lý', 'Đã xác nhận', 'Đang giao', 'Hoàn thành', 'Đã hủy'],
        datasets: [{
            data: [
                <?php echo $orderStatus['pending']; ?>,
                <?php echo $orderStatus['confirmed']; ?>,
                <?php echo $orderStatus['shipping']; ?>,
                <?php echo $orderStatus['completed']; ?>,
                <?php echo $orderStatus['cancelled']; ?>
            ],
            backgroundColor: [
                'rgba(251, 191, 36, 0.8)',
                'rgba(59, 130, 246, 0.8)',
                'rgba(139, 92, 246, 0.8)',
                'rgba(16, 185, 129, 0.8)',
                'rgba(239, 68, 68, 0.8)'
            ],
            borderColor: [
                'rgba(251, 191, 36, 1)',
                'rgba(59, 130, 246, 1)',
                'rgba(139, 92, 246, 1)',
                'rgba(16, 185, 129, 1)',
                'rgba(239, 68, 68, 1)'
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        animation: {
            animateRotate: true,
            animateScale: true,
            duration: 2000,
            easing: 'easeInOutQuart'
        },
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: '#fff',
                    padding: 15,
                    font: { size: 13 }
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let label = context.label || '';
                        let value = context.parsed || 0;
                        let total = context.dataset.data.reduce((a, b) => a + b, 0);
                        let percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                        return label + ': ' + value + ' (' + percentage + '%)';
                    }
                }
            }
        }
    }
});

// Order Bar Chart
const orderBarCtx = document.getElementById('orderBarChart').getContext('2d');
const orderBarChart = new Chart(orderBarCtx, {
    type: 'bar',
    data: {
        labels: ['Chờ xử lý', 'Đã xác nhận', 'Đang giao', 'Hoàn thành', 'Đã hủy'],
        datasets: [{
            label: 'Số lượng đơn hàng',
            data: [
                <?php echo $orderStatus['pending']; ?>,
                <?php echo $orderStatus['confirmed']; ?>,
                <?php echo $orderStatus['shipping']; ?>,
                <?php echo $orderStatus['completed']; ?>,
                <?php echo $orderStatus['cancelled']; ?>
            ],
            backgroundColor: [
                'rgba(251, 191, 36, 0.8)',
                'rgba(59, 130, 246, 0.8)',
                'rgba(139, 92, 246, 0.8)',
                'rgba(16, 185, 129, 0.8)',
                'rgba(239, 68, 68, 0.8)'
            ],
            borderColor: [
                'rgba(251, 191, 36, 1)',
                'rgba(59, 130, 246, 1)',
                'rgba(139, 92, 246, 1)',
                'rgba(16, 185, 129, 1)',
                'rgba(239, 68, 68, 1)'
            ],
            borderWidth: 2,
        animation: {
            duration: 2000,
            easing: 'easeInOutQuart',
            delay: (context) => {
                let delay = 0;
                if (context.type === 'data' && context.mode === 'default') {
                    delay = context.dataIndex * 200;
                }
                return delay;
            }
        },
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Số lượng: ' + context.parsed.y;
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    color: '#a78bfa',
                    stepSize: 1
                },
                grid: {
                    color: 'rgba(16, 185, 129, 0.1)'
                }
            },
            x: {
                ticks: {
                    color: '#a78bfa',
                    font: { size: 11 }
                },
                grid: {
                    color: 'rgba(16, 185, 129, 0.1)'
                }
            }
        }
    }
});
</script>

<?php renderStaffLayout('Dashboard'); ?>
