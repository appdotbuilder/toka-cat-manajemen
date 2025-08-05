import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/react';

interface DashboardStats {
    totalProducts: number;
    totalRawMaterials: number;
    totalCustomers: number;
    totalSuppliers: number;
    todaySales: number;
    monthlySales: number;
}

interface LowStockProduct {
    id: number;
    name: string;
    current_stock: number;
    minimum_stock: number;
    category: {
        name: string;
    };
}

interface LowStockRawMaterial {
    id: number;
    name: string;
    current_stock: number;
    minimum_stock: number;
    unit: {
        name: string;
        symbol: string;
    };
}

interface RecentSale {
    id: number;
    invoice_number: string;
    total_amount: number;
    sale_date: string;
    customer?: {
        name: string;
    };
    user: {
        name: string;
    };
}

interface Props {
    stats: DashboardStats;
    lowStockProducts: LowStockProduct[];
    lowStockRawMaterials: LowStockRawMaterial[];
    recentSales: RecentSale[];
    [key: string]: unknown;
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

export default function Dashboard({ stats, lowStockProducts, lowStockRawMaterials, recentSales }: Props) {
    const formatCurrency = (amount: number) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
        }).format(amount);
    };

    const formatDate = (dateString: string) => {
        return new Date(dateString).toLocaleDateString('id-ID', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
        });
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard - Toka Cat" />
            
            <div className="space-y-6">
                {/* Welcome Header */}
                <div className="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl p-6 text-white">
                    <div className="flex items-center space-x-3">
                        <div className="text-3xl">🎨</div>
                        <div>
                            <h1 className="text-2xl font-bold">Selamat Datang di Toka Cat</h1>
                            <p className="text-indigo-100">Kelola toko cat Anda dengan mudah dan efisien</p>
                        </div>
                    </div>
                </div>

                {/* Stats Grid */}
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {/* Products */}
                    <div className="bg-white rounded-xl p-6 shadow-md border border-gray-100 dark:bg-gray-800 dark:border-gray-700">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Total Produk</p>
                                <p className="text-3xl font-bold text-gray-900 dark:text-white">{stats.totalProducts}</p>
                            </div>
                            <div className="text-3xl">📦</div>
                        </div>
                    </div>

                    {/* Raw Materials */}
                    <div className="bg-white rounded-xl p-6 shadow-md border border-gray-100 dark:bg-gray-800 dark:border-gray-700">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Bahan Baku</p>
                                <p className="text-3xl font-bold text-gray-900 dark:text-white">{stats.totalRawMaterials}</p>
                            </div>
                            <div className="text-3xl">🧪</div>
                        </div>
                    </div>

                    {/* Today Sales */}
                    <div className="bg-white rounded-xl p-6 shadow-md border border-gray-100 dark:bg-gray-800 dark:border-gray-700">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Penjualan Hari Ini</p>
                                <p className="text-2xl font-bold text-green-600">{formatCurrency(stats.todaySales)}</p>
                            </div>
                            <div className="text-3xl">💰</div>
                        </div>
                    </div>

                    {/* Monthly Sales */}
                    <div className="bg-white rounded-xl p-6 shadow-md border border-gray-100 dark:bg-gray-800 dark:border-gray-700">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Penjualan Bulan Ini</p>
                                <p className="text-2xl font-bold text-blue-600">{formatCurrency(stats.monthlySales)}</p>
                            </div>
                            <div className="text-3xl">📊</div>
                        </div>
                    </div>

                    {/* Customers */}
                    <div className="bg-white rounded-xl p-6 shadow-md border border-gray-100 dark:bg-gray-800 dark:border-gray-700">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Total Pelanggan</p>
                                <p className="text-3xl font-bold text-gray-900 dark:text-white">{stats.totalCustomers}</p>
                            </div>
                            <div className="text-3xl">👥</div>
                        </div>
                    </div>

                    {/* Suppliers */}
                    <div className="bg-white rounded-xl p-6 shadow-md border border-gray-100 dark:bg-gray-800 dark:border-gray-700">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Total Supplier</p>
                                <p className="text-3xl font-bold text-gray-900 dark:text-white">{stats.totalSuppliers}</p>
                            </div>
                            <div className="text-3xl">🏭</div>
                        </div>
                    </div>
                </div>

                {/* Low Stock Alerts & Recent Sales */}
                <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {/* Low Stock Products */}
                    <div className="bg-white rounded-xl p-6 shadow-md border border-gray-100 dark:bg-gray-800 dark:border-gray-700">
                        <div className="flex items-center space-x-2 mb-4">
                            <div className="text-2xl">⚠️</div>
                            <h3 className="text-lg font-semibold text-gray-900 dark:text-white">Produk Stok Menipis</h3>
                        </div>
                        {lowStockProducts.length > 0 ? (
                            <div className="space-y-3">
                                {lowStockProducts.map((product) => (
                                    <div key={product.id} className="flex items-center justify-between p-3 bg-red-50 rounded-lg border border-red-200 dark:bg-red-900/20 dark:border-red-800">
                                        <div>
                                            <p className="font-medium text-gray-900 dark:text-white">{product.name}</p>
                                            <p className="text-sm text-gray-600 dark:text-gray-400">
                                                {product.category.name}
                                            </p>
                                        </div>
                                        <div className="text-right">
                                            <p className="text-sm font-medium text-red-600">
                                                {product.current_stock} / {product.minimum_stock}
                                            </p>
                                            <p className="text-xs text-red-500">pcs</p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        ) : (
                            <p className="text-gray-500 dark:text-gray-400">Semua produk stok aman ✅</p>
                        )}
                    </div>

                    {/* Low Stock Raw Materials */}
                    <div className="bg-white rounded-xl p-6 shadow-md border border-gray-100 dark:bg-gray-800 dark:border-gray-700">
                        <div className="flex items-center space-x-2 mb-4">
                            <div className="text-2xl">🧪</div>
                            <h3 className="text-lg font-semibold text-gray-900 dark:text-white">Bahan Baku Menipis</h3>
                        </div>
                        {lowStockRawMaterials.length > 0 ? (
                            <div className="space-y-3">
                                {lowStockRawMaterials.map((material) => (
                                    <div key={material.id} className="flex items-center justify-between p-3 bg-yellow-50 rounded-lg border border-yellow-200 dark:bg-yellow-900/20 dark:border-yellow-800">
                                        <div>
                                            <p className="font-medium text-gray-900 dark:text-white">{material.name}</p>
                                        </div>
                                        <div className="text-right">
                                            <p className="text-sm font-medium text-yellow-600">
                                                {material.current_stock} / {material.minimum_stock}
                                            </p>
                                            <p className="text-xs text-yellow-500">{material.unit.symbol}</p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        ) : (
                            <p className="text-gray-500 dark:text-gray-400">Semua bahan baku stok aman ✅</p>
                        )}
                    </div>
                </div>

                {/* Recent Sales */}
                <div className="bg-white rounded-xl p-6 shadow-md border border-gray-100 dark:bg-gray-800 dark:border-gray-700">
                    <div className="flex items-center space-x-2 mb-4">
                        <div className="text-2xl">🛒</div>
                        <h3 className="text-lg font-semibold text-gray-900 dark:text-white">Transaksi Terbaru</h3>
                    </div>
                    {recentSales.length > 0 ? (
                        <div className="overflow-x-auto">
                            <table className="w-full">
                                <thead>
                                    <tr className="border-b border-gray-200 dark:border-gray-700">
                                        <th className="text-left py-2 text-sm font-medium text-gray-600 dark:text-gray-400">Invoice</th>
                                        <th className="text-left py-2 text-sm font-medium text-gray-600 dark:text-gray-400">Tanggal</th>
                                        <th className="text-left py-2 text-sm font-medium text-gray-600 dark:text-gray-400">Pelanggan</th>
                                        <th className="text-left py-2 text-sm font-medium text-gray-600 dark:text-gray-400">Kasir</th>
                                        <th className="text-right py-2 text-sm font-medium text-gray-600 dark:text-gray-400">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {recentSales.map((sale) => (
                                        <tr key={sale.id} className="border-b border-gray-100 dark:border-gray-800">
                                            <td className="py-3 text-sm font-medium text-gray-900 dark:text-white">
                                                {sale.invoice_number}
                                            </td>
                                            <td className="py-3 text-sm text-gray-600 dark:text-gray-400">
                                                {formatDate(sale.sale_date)}
                                            </td>
                                            <td className="py-3 text-sm text-gray-600 dark:text-gray-400">
                                                {sale.customer?.name || 'Umum'}
                                            </td>
                                            <td className="py-3 text-sm text-gray-600 dark:text-gray-400">
                                                {sale.user.name}
                                            </td>
                                            <td className="py-3 text-sm font-medium text-green-600 text-right">
                                                {formatCurrency(sale.total_amount)}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    ) : (
                        <p className="text-gray-500 dark:text-gray-400">Belum ada transaksi 📝</p>
                    )}
                </div>
            </div>
        </AppLayout>
    );
}