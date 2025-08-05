import { type SharedData } from '@/types';
import { Head, Link, usePage } from '@inertiajs/react';

export default function Welcome() {
    const { auth } = usePage<SharedData>().props;

    return (
        <>
            <Head title="Toka Cat - Manajemen Toko Cat">
                <link rel="preconnect" href="https://fonts.bunny.net" />
                <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
            </Head>
            <div className="flex min-h-screen flex-col bg-gradient-to-br from-blue-50 to-indigo-100 p-6 text-gray-800 lg:p-8 dark:from-gray-900 dark:to-gray-800 dark:text-gray-200">
                {/* Header */}
                <header className="mb-8 w-full max-w-6xl mx-auto">
                    <nav className="flex items-center justify-between">
                        <div className="flex items-center space-x-3">
                            <div className="text-3xl">🎨</div>
                            <h1 className="text-2xl font-bold text-indigo-600 dark:text-indigo-400">Toka Cat</h1>
                        </div>
                        <div className="flex items-center gap-4">
                            {auth.user ? (
                                <Link
                                    href={route('dashboard')}
                                    className="inline-flex items-center px-6 py-2 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-colors shadow-md"
                                >
                                    Dashboard
                                </Link>
                            ) : (
                                <>
                                    <Link
                                        href={route('login')}
                                        className="inline-flex items-center px-4 py-2 text-indigo-600 font-medium hover:text-indigo-800 transition-colors dark:text-indigo-400"
                                    >
                                        Masuk
                                    </Link>
                                    <Link
                                        href={route('register')}
                                        className="inline-flex items-center px-6 py-2 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-colors shadow-md"
                                    >
                                        Daftar
                                    </Link>
                                </>
                            )}
                        </div>
                    </nav>
                </header>

                {/* Main Content */}
                <main className="flex-1 w-full max-w-6xl mx-auto">
                    {/* Hero Section */}
                    <div className="text-center mb-16">
                        <div className="mb-6">
                            <div className="text-8xl mb-4">🎨</div>
                            <h1 className="text-5xl font-bold text-gray-900 mb-4 dark:text-white">
                                Toka Cat
                            </h1>
                            <p className="text-xl text-gray-600 mb-8 dark:text-gray-300">
                                Sistem Manajemen Toko Cat Modern & Terintegrasi
                            </p>
                        </div>
                        
                        {!auth.user && (
                            <div className="flex flex-col sm:flex-row gap-4 justify-center">
                                <Link
                                    href={route('register')}
                                    className="inline-flex items-center px-8 py-3 bg-indigo-600 text-white text-lg font-semibold rounded-xl hover:bg-indigo-700 transition-colors shadow-lg"
                                >
                                    🚀 Mulai Gratis
                                </Link>
                                <Link
                                    href={route('login')}
                                    className="inline-flex items-center px-8 py-3 bg-white text-indigo-600 text-lg font-semibold rounded-xl border border-indigo-200 hover:bg-indigo-50 transition-colors shadow-lg dark:bg-gray-800 dark:text-indigo-400 dark:border-gray-600 dark:hover:bg-gray-700"
                                >
                                    📊 Masuk ke Akun
                                </Link>
                            </div>
                        )}
                    </div>

                    {/* Features Grid */}
                    <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                        {/* Inventory Management */}
                        <div className="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 dark:bg-gray-800 dark:border-gray-700">
                            <div className="text-4xl mb-4">📦</div>
                            <h3 className="text-xl font-semibold mb-3 text-gray-900 dark:text-white">
                                Manajemen Inventori
                            </h3>
                            <ul className="text-gray-600 dark:text-gray-300 space-y-2">
                                <li>• Kelola bahan baku & produk jadi</li>
                                <li>• Tracking stok real-time</li>
                                <li>• Notifikasi stok menipis</li>
                                <li>• Barcode untuk produk</li>
                            </ul>
                        </div>

                        {/* Sales Module */}
                        <div className="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 dark:bg-gray-800 dark:border-gray-700">
                            <div className="text-4xl mb-4">💰</div>
                            <h3 className="text-xl font-semibold mb-3 text-gray-900 dark:text-white">
                                Modul Penjualan
                            </h3>
                            <ul className="text-gray-600 dark:text-gray-300 space-y-2">
                                <li>• Transaksi penjualan cepat</li>
                                <li>• Multiple payment methods</li>
                                <li>• Cetak struk & invoice</li>
                                <li>• Riwayat transaksi lengkap</li>
                            </ul>
                        </div>

                        {/* Reports */}
                        <div className="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 dark:bg-gray-800 dark:border-gray-700">
                            <div className="text-4xl mb-4">📊</div>
                            <h3 className="text-xl font-semibold mb-3 text-gray-900 dark:text-white">
                                Laporan & Analitik
                            </h3>
                            <ul className="text-gray-600 dark:text-gray-300 space-y-2">
                                <li>• Laporan penjualan harian/bulanan</li>
                                <li>• Analisis keuntungan</li>
                                <li>• Laporan stok & pembelian</li>
                                <li>• Dashboard real-time</li>
                            </ul>
                        </div>

                        {/* User Management */}
                        <div className="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 dark:bg-gray-800 dark:border-gray-700">
                            <div className="text-4xl mb-4">👥</div>
                            <h3 className="text-xl font-semibold mb-3 text-gray-900 dark:text-white">
                                Manajemen Pengguna
                            </h3>
                            <ul className="text-gray-600 dark:text-gray-300 space-y-2">
                                <li>• Role-based access (Admin/Kasir/Gudang)</li>
                                <li>• Data pelanggan & supplier</li>
                                <li>• Multi-user support</li>
                                <li>• Activity tracking</li>
                            </ul>
                        </div>

                        {/* Configuration */}
                        <div className="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 dark:bg-gray-800 dark:border-gray-700">
                            <div className="text-4xl mb-4">⚙️</div>
                            <h3 className="text-xl font-semibold mb-3 text-gray-900 dark:text-white">
                                Pengaturan Fleksibel
                            </h3>
                            <ul className="text-gray-600 dark:text-gray-300 space-y-2">
                                <li>• Kategori & satuan custom</li>
                                <li>• Pengaturan pajak & diskon</li>
                                <li>• Template invoice</li>
                                <li>• Backup & restore data</li>
                            </ul>
                        </div>

                        {/* Technology */}
                        <div className="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 dark:bg-gray-800 dark:border-gray-700">
                            <div className="text-4xl mb-4">🚀</div>
                            <h3 className="text-xl font-semibold mb-3 text-gray-900 dark:text-white">
                                Teknologi Modern
                            </h3>
                            <ul className="text-gray-600 dark:text-gray-300 space-y-2">
                                <li>• Laravel + PostgreSQL</li>
                                <li>• Responsive design</li>
                                <li>• Real-time updates</li>
                                <li>• Cloud-ready architecture</li>
                            </ul>
                        </div>
                    </div>

                    {/* Roles Section */}
                    <div className="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl p-8 text-white mb-16">
                        <h2 className="text-3xl font-bold text-center mb-8">Peran Pengguna</h2>
                        <div className="grid md:grid-cols-3 gap-6">
                            <div className="text-center">
                                <div className="text-4xl mb-4">👑</div>
                                <h3 className="text-xl font-semibold mb-2">Admin</h3>
                                <p className="text-indigo-100">Akses penuh ke semua fitur & pengaturan sistem</p>
                            </div>
                            <div className="text-center">
                                <div className="text-4xl mb-4">💳</div>
                                <h3 className="text-xl font-semibold mb-2">Kasir</h3>
                                <p className="text-indigo-100">Fokus pada transaksi penjualan & customer service</p>
                            </div>
                            <div className="text-center">
                                <div className="text-4xl mb-4">📋</div>
                                <h3 className="text-xl font-semibold mb-2">Gudang</h3>
                                <p className="text-indigo-100">Mengelola stok bahan baku & produk jadi</p>
                            </div>
                        </div>
                    </div>

                    {/* CTA Section */}
                    {!auth.user && (
                        <div className="text-center bg-white rounded-2xl p-8 shadow-lg border border-gray-100 dark:bg-gray-800 dark:border-gray-700">
                            <h2 className="text-3xl font-bold mb-4 text-gray-900 dark:text-white">
                                Siap Mengoptimalkan Toko Cat Anda? 🎨
                            </h2>
                            <p className="text-xl text-gray-600 mb-8 dark:text-gray-300">
                                Bergabunglah dengan pemilik toko cat yang telah merasakan kemudahan Toka Cat
                            </p>
                            <div className="flex flex-col sm:flex-row gap-4 justify-center">
                                <Link
                                    href={route('register')}
                                    className="inline-flex items-center px-8 py-3 bg-indigo-600 text-white text-lg font-semibold rounded-xl hover:bg-indigo-700 transition-colors shadow-lg"
                                >
                                    🎯 Coba Sekarang - GRATIS
                                </Link>
                                <Link
                                    href={route('login')}
                                    className="inline-flex items-center px-8 py-3 bg-gray-100 text-gray-700 text-lg font-semibold rounded-xl hover:bg-gray-200 transition-colors shadow-lg dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                                >
                                    📱 Demo Login
                                </Link>
                            </div>
                        </div>
                    )}
                </main>

                {/* Footer */}
                <footer className="mt-16 w-full max-w-6xl mx-auto text-center">
                    <div className="border-t border-gray-200 pt-8 dark:border-gray-700">
                        <p className="text-gray-600 dark:text-gray-400">
                            © 2024 Toka Cat. Sistem manajemen toko cat terpercaya untuk bisnis Anda.
                        </p>
                        <p className="mt-2 text-sm text-gray-500 dark:text-gray-500">
                            Dibuat dengan ❤️ menggunakan Laravel & React
                        </p>
                    </div>
                </footer>
            </div>
        </>
    );
}