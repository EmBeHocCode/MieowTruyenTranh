<?php
require_once 'admin_layout.php';
startAdminLayout('Dashboard');

// Lấy database connection
try {
    $db = new Database();
    $conn = $db->connect();
    
    // Count products
    $stmt = $conn->query("SELECT COUNT(*) as total FROM sach");
    $products_count = $stmt->fetch()['total'];
    
    // Count orders
    $stmt = $conn->query("SELECT COUNT(*) as total FROM donhang");
    $orders_count = $stmt->fetch()['total'];
    
    // Count users
    $stmt = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'customer'");
    $users_count = $stmt->fetch()['total'];
    
    // Calculate revenue
    $stmt = $conn->query("SELECT SUM(TongTien) as total FROM donhang WHERE TrangThai = 'completed'");
    $revenue = $stmt->fetch()['total'] ?? 0;
    
    // Pending orders
    $stmt = $conn->query("SELECT COUNT(*) as total FROM donhang WHERE TrangThai = 'pending'");
    $pending_orders = $stmt->fetch()['total'];
    
    // Today's orders
    $stmt = $conn->query("SELECT COUNT(*) as total FROM donhang WHERE DATE(NgayDat) = CURDATE()");
    $today_orders = $stmt->fetch()['total'];
    
    // Today's revenue
    $stmt = $conn->query("SELECT SUM(TongTien) as total FROM donhang WHERE DATE(NgayDat) = CURDATE() AND TrangThai = 'completed'");
    $today_revenue = $stmt->fetch()['total'] ?? 0;
    
    // Low stock products (< 10)
    $stmt = $conn->query("SELECT COUNT(*) as total FROM sach WHERE SoLuong < 10 AND SoLuong > 0");
    $low_stock = $stmt->fetch()['total'];
    
    // Out of stock
    $stmt = $conn->query("SELECT COUNT(*) as total FROM sach WHERE SoLuong = 0");
    $out_stock = $stmt->fetch()['total'];
    
    // HOT products
    $stmt = $conn->query("SELECT COUNT(*) as total FROM sach WHERE IsHot = 1");
    $hot_products = $stmt->fetch()['total'];
    
    // NEW products
    $stmt = $conn->query("SELECT COUNT(*) as total FROM sach WHERE IsMoi = 1");
    $new_products = $stmt->fetch()['total'];
    
    // SALE products
    $stmt = $conn->query("SELECT COUNT(*) as total FROM sach WHERE IsGiamGia = 1");
    $sale_products = $stmt->fetch()['total'];
?>

<!-- Statistics Cards -->
<div class="stats-grid">
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%);">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($products_count); ?></h3>
                        <p>Sản phẩm</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($orders_count); ?></h3>
                        <p>Đơn hàng</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($users_count); ?></h3>
                        <p>Khách hàng</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo formatPrice($revenue); ?></h3>
                        <p>Doanh thu</p>
                    </div>
                </div>
            </div>
            
            <!-- Secondary Stats Row -->
            <div class="stats-grid stats-grid-small">
                <div class="stat-card stat-card-small">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($pending_orders); ?></h3>
                        <p>Đơn chờ xử lý</p>
                    </div>
                </div>
                
                <div class="stat-card stat-card-small">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($today_orders); ?></h3>
                        <p>Đơn hôm nay</p>
                    </div>
                </div>
                
                <div class="stat-card stat-card-small">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo formatPrice($today_revenue); ?></h3>
                        <p>Doanh thu hôm nay</p>
                    </div>
                </div>
                

            </div>
            
            <!-- Status Stats Row -->
            <div class="stats-grid stats-grid-status">
                <div class="stat-card stat-card-status" style="border-left: 4px solid #ef4444;">
                    <div class="stat-status-content">
                        <div class="stat-status-icon" style="color: #ef4444;">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="stat-status-info">
                            <h4><?php echo number_format($out_stock); ?></h4>
                            <p>Hết hàng</p>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card stat-card-status" style="border-left: 4px solid #f59e0b;">
                    <div class="stat-status-content">
                        <div class="stat-status-icon" style="color: #f59e0b;">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <div class="stat-status-info">
                            <h4><?php echo number_format($low_stock); ?></h4>
                            <p>Sắp hết (&lt;10)</p>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card stat-card-status" style="border-left: 4px solid #ef4444;">
                    <div class="stat-status-content">
                        <div class="stat-status-icon" style="color: #ef4444;">
                            <i class="fas fa-fire"></i>
                        </div>
                        <div class="stat-status-info">
                            <h4><?php echo number_format($hot_products); ?></h4>
                            <p>HOT</p>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card stat-card-status" style="border-left: 4px solid #10b981;">
                    <div class="stat-status-content">
                        <div class="stat-status-icon" style="color: #10b981;">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="stat-status-info">
                            <h4><?php echo number_format($new_products); ?></h4>
                            <p>MỚI</p>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card stat-card-status" style="border-left: 4px solid #ec4899;">
                    <div class="stat-status-content">
                        <div class="stat-status-icon" style="color: #ec4899;">
                            <i class="fas fa-tag"></i>
                        </div>
                        <div class="stat-status-info">
                            <h4><?php echo number_format($sale_products); ?></h4>
                            <p>GIẢM GIÁ</p>
                        </div>
                    </div>
                </div>
            </div>
                
                <?php
                } catch (Exception $e) {
                    echo '<p>Không thể tải thống kê</p>';
                }
                ?>
            
            <!-- Charts Row -->
            <div class="charts-grid">
                <!-- Revenue Chart -->
                <div class="admin-section chart-container">
                    <h2><i class="fas fa-chart-line"></i> Doanh thu 12 tháng gần nhất</h2>
                    <canvas id="revenueChart"></canvas>
                </div>
                
                <!-- Order Status Chart -->
                <div class="admin-section chart-container">
                    <h2><i class="fas fa-chart-pie"></i> Trạng thái đơn hàng</h2>
                    <canvas id="orderStatusChart"></canvas>
                </div>
            </div>
            
            <!-- Best Selling Products -->
            <div class="admin-section">
                <h2><i class="fas fa-chart-bar"></i> Top 10 sản phẩm bán chạy</h2>
                <canvas id="topProductsChart" style="max-height: 400px;"></canvas>
            </div>
            
            <!-- Recent Orders -->
            <div class="admin-section">
                <h2><i class="fas fa-shopping-bag"></i> Đơn hàng mới nhất</h2>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Mã đơn</th>
                                <th>Khách hàng</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                                <th>Ngày đặt</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $stmt = $conn->query("SELECT d.*, u.username 
                                                      FROM donhang d 
                                                      LEFT JOIN users u ON d.user_id = u.id 
                                                      ORDER BY d.NgayDat DESC 
                                                      LIMIT 10");
                                $orders = $stmt->fetchAll();
                                
                                if (count($orders) > 0):
                                    foreach ($orders as $order):
                            ?>
                                <tr>
                                    <td><strong>#<?php echo $order['MaDonHang']; ?></strong></td>
                                    <td><?php echo $order['username'] ?? $order['HoTen']; ?></td>
                                    <td><?php echo formatPrice($order['TongTien']); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $order['TrangThai']; ?>">
                                            <?php 
                                            $status_text = [
                                                'pending' => 'Chờ xử lý',
                                                'processing' => 'Đang xử lý',
                                                'confirmed' => 'Đã xác nhận',
                                                'shipping' => 'Đang giao',
                                                'completed' => 'Hoàn thành',
                                                'cancelled' => 'Đã hủy'
                                            ];
                                            echo $status_text[$order['TrangThai']] ?? $order['TrangThai'];
                                            ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($order['NgayDat'])); ?></td>
                                    <td>
                                        <a href="orders.php?id=<?php echo $order['MaDonHang']; ?>" class="btn-action">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php 
                                    endforeach;
                                else:
                            ?>
                                <tr>
                                    <td colspan="6" style="text-align: center;">Chưa có đơn hàng nào</td>
                                </tr>
                            <?php 
                                endif;
                            } catch (Exception $e) {
                                echo '<tr><td colspan="6">Không thể tải đơn hàng</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

<style>
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    margin-bottom: 30px;
}

.stats-grid-small {
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

.stats-grid-status {
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 15px;
    margin-bottom: 40px;
}

.stat-card-small {
    padding: 20px;
}

.stat-card-status {
    padding: 15px 20px;
    flex-direction: row;
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.6) 0%, rgba(91, 33, 182, 0.2) 100%);
}

.stat-status-content {
    display: flex;
    align-items: center;
    gap: 15px;
    width: 100%;
}

.stat-status-icon {
    font-size: 32px;
    opacity: 0.9;
}

.stat-status-info h4 {
    margin: 0 0 5px 0;
    font-size: 24px;
    color: var(--text-light);
}

.stat-status-info p {
    margin: 0;
    font-size: 12px;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.admin-section {
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.8) 0%, rgba(91, 33, 182, 0.4) 100%);
    border-radius: 15px;
    padding: 30px;
    border: 2px solid rgba(124, 58, 237, 0.3);
    margin-bottom: 30px;
}

.admin-section h2 {
    margin: 0 0 25px 0;
    font-size: 24px;
    background: linear-gradient(135deg, #a78bfa 0%, #ec4899 100%);
    background-clip: text;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: flex;
    align-items: center;
    gap: 10px;
}

.table-responsive {
    overflow-x: auto;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
}

.admin-table th {
    background: rgba(124, 58, 237, 0.2);
    padding: 15px;
    text-align: left;
    color: var(--text-light);
    font-weight: 600;
    border-bottom: 2px solid rgba(124, 58, 237, 0.3);
}

.admin-table td {
    padding: 15px;
    border-bottom: 1px solid rgba(124, 58, 237, 0.1);
    color: var(--text-light);
}

.admin-table tr:hover {
    background: rgba(124, 58, 237, 0.1);
}

.status-badge {
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
}

.status-pending {
    background: rgba(251, 191, 36, 0.2);
    color: #fbbf24;
    border: 1px solid rgba(251, 191, 36, 0.5);
}

.status-processing {
    background: rgba(59, 130, 246, 0.2);
    color: #3b82f6;
    border: 1px solid rgba(59, 130, 246, 0.5);
}

.status-completed {
    background: rgba(34, 197, 94, 0.2);
    color: #22c55e;
    border: 1px solid rgba(34, 197, 94, 0.5);
}

.status-cancelled {
    background: rgba(239, 68, 68, 0.2);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.5);
}

.btn-action {
    padding: 8px 12px;
    background: linear-gradient(135deg, var(--primary-purple) 0%, var(--galaxy-pink) 100%);
    color: white;
    border-radius: 8px;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s;
}

.btn-action:hover {
    transform: scale(1.1);
    box-shadow: 0 5px 15px rgba(124, 58, 237, 0.5);
}

.charts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
    gap: 25px;
    margin-bottom: 30px;
}

.chart-container {
    min-height: 350px;
}

.chart-container canvas {
    max-height: 300px;
}
</style>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Revenue Chart Data
<?php
try {
    // Get revenue for last 12 months
    $revenueData = [];
    $monthLabels = [];
    
    for ($i = 11; $i >= 0; $i--) {
        $date = date('Y-m', strtotime("-$i months"));
        $monthLabels[] = date('M Y', strtotime("-$i months"));
        
        $stmt = $conn->prepare("SELECT COALESCE(SUM(TongTien), 0) as revenue 
                                FROM donhang 
                                WHERE DATE_FORMAT(NgayDat, '%Y-%m') = ? 
                                AND TrangThai != 'cancelled'");
        $stmt->execute([$date]);
        $revenueData[] = $stmt->fetch()['revenue'];
    }
    
    // Get order status counts
    $stmt = $conn->query("SELECT TrangThai, COUNT(*) as count 
                          FROM donhang 
                          GROUP BY TrangThai");
    $orderStatus = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    // Get top selling products
    $stmt = $conn->query("SELECT s.TenSach, SUM(ct.SoLuong) as total_sold
                          FROM chitietdonhang ct
                          JOIN sach s ON ct.MaSach = s.MaSach
                          JOIN donhang d ON ct.MaDonHang = d.MaDonHang
                          WHERE d.TrangThai != 'cancelled'
                          GROUP BY ct.MaSach
                          ORDER BY total_sold DESC
                          LIMIT 10");
    $topProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
const revenueChart = new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($monthLabels); ?>,
        datasets: [{
            label: 'Doanh thu (VNĐ)',
            data: <?php echo json_encode($revenueData); ?>,
            borderColor: 'rgba(124, 58, 237, 1)',
            backgroundColor: 'rgba(124, 58, 237, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: 'rgba(236, 72, 153, 1)',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                labels: {
                    color: '#fff',
                    font: { size: 14 }
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let label = context.dataset.label || '';
                        if (label) {
                            label += ': ';
                        }
                        label += new Intl.NumberFormat('vi-VN', {
                            style: 'currency',
                            currency: 'VND'
                        }).format(context.parsed.y);
                        return label;
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    color: '#a78bfa',
                    callback: function(value) {
                        return new Intl.NumberFormat('vi-VN', {
                            notation: 'compact',
                            compactDisplay: 'short'
                        }).format(value) + 'đ';
                    }
                },
                grid: {
                    color: 'rgba(124, 58, 237, 0.1)'
                }
            },
            x: {
                ticks: {
                    color: '#a78bfa'
                },
                grid: {
                    color: 'rgba(124, 58, 237, 0.1)'
                }
            }
        }
    }
});

// Order Status Chart
const orderStatusCtx = document.getElementById('orderStatusChart').getContext('2d');
const orderStatusChart = new Chart(orderStatusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Chờ xử lý', 'Đang xử lý', 'Hoàn thành', 'Đã hủy'],
        datasets: [{
            data: [
                <?php echo $orderStatus['pending'] ?? 0; ?>,
                <?php echo $orderStatus['processing'] ?? 0; ?>,
                <?php echo $orderStatus['completed'] ?? 0; ?>,
                <?php echo $orderStatus['cancelled'] ?? 0; ?>
            ],
            backgroundColor: [
                'rgba(251, 191, 36, 0.8)',
                'rgba(59, 130, 246, 0.8)',
                'rgba(34, 197, 94, 0.8)',
                'rgba(239, 68, 68, 0.8)'
            ],
            borderColor: [
                'rgba(251, 191, 36, 1)',
                'rgba(59, 130, 246, 1)',
                'rgba(34, 197, 94, 1)',
                'rgba(239, 68, 68, 1)'
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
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
                        let percentage = ((value / total) * 100).toFixed(1);
                        return label + ': ' + value + ' (' + percentage + '%)';
                    }
                }
            }
        }
    }
});

// Top Products Chart
const topProductsCtx = document.getElementById('topProductsChart').getContext('2d');
const topProductsChart = new Chart(topProductsCtx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_column($topProducts, 'TenSach')); ?>,
        datasets: [{
            label: 'Số lượng đã bán',
            data: <?php echo json_encode(array_column($topProducts, 'total_sold')); ?>,
            backgroundColor: 'rgba(236, 72, 153, 0.8)',
            borderColor: 'rgba(236, 72, 153, 1)',
            borderWidth: 2,
            borderRadius: 8
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                labels: {
                    color: '#fff',
                    font: { size: 14 }
                }
            }
        },
        scales: {
            y: {
                ticks: {
                    color: '#a78bfa',
                    font: { size: 12 }
                },
                grid: {
                    color: 'rgba(124, 58, 237, 0.1)'
                }
            },
            x: {
                beginAtZero: true,
                ticks: {
                    color: '#a78bfa',
                    stepSize: 1
                },
                grid: {
                    color: 'rgba(124, 58, 237, 0.1)'
                }
            }
        }
    }
});

<?php
} catch (Exception $e) {
    echo "console.error('Error loading charts: " . $e->getMessage() . "');";
}
?>
</script>

<?php
renderAdminLayout('Dashboard');
?>
