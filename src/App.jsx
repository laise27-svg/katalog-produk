import React, { useState, useEffect } from 'react';
import { api } from './lib/api';

export default function App() {
    const [products, setProducts] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);

    const fetchProducts = async () => {
        setLoading(true);
        setError(null);
        try {
            const data = await api('/products');
            setProducts(Array.isArray(data) ? data : data.products || []);
        } catch (err) {
            setError(err.message || 'Gagal memuat data produk.');
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchProducts();
    }, []);

    const formatRupiah = (price) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(price || 0);
    };

    return (
        <div className="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
            <div className="max-w-7xl mx-auto">
                <header className="mb-8 text-center">
                    <h1 className="text-3xl font-extrabold text-gray-900">Katalog Produk</h1>
                    <p className="mt-2 text-sm text-gray-600">Temukan produk pilihan terbaik kami.</p>
                </header>

                {loading && (
                    <div className="flex justify-center items-center py-20">
                        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
                        <span className="ml-3 text-gray-700 font-medium">Memuat produk...</span>
                    </div>
                )}

                {error && (
                    <div className="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded-md shadow-sm max-w-lg mx-auto">
                        <div className="flex">
                            <div className="ml-3">
                                <p className="text-sm text-red-700 font-medium">{error}</p>
                                <button
                                    onClick={fetchProducts}
                                    className="mt-3 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                >
                                    Coba Lagi
                                </button>
                            </div>
                        </div>
                    </div>
                )}

                {!loading && !error && products.length === 0 && (
                    <div className="text-center py-12 text-gray-500">
                        Tidak ada produk ditemukan.
                    </div>
                )}

                {!loading && !error && products.length > 0 && (
                    <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        {products.map((product) => {
                            const id = product.id || product._id;
                            const name = product.name || product.nama || 'Produk Tanpa Nama';
                            const price = product.price || product.harga || 0;
                            const description = product.description || product.deskripsi || '';
                            const category = product.category || product.kategori || 'Umum';
                            const stock = product.stock !== undefined ? product.stock : (product.stok !== undefined ? product.stok : 0);
                            const image = product.image || product.gambar || 'https://picsum.photos/400/250';

                            return (
                                <div key={id} className="bg-white rounded-lg shadow-md overflow-hidden flex flex-col hover:shadow-lg transition-shadow duration-300">
                                    <div className="h-48 w-full bg-gray-200 overflow-hidden relative">
                                        <img
                                            src={image}
                                            alt={name}
                                            className="w-full h-full object-cover"
                                            onError={(e) => { e.target.src = 'https://picsum.photos/400/250'; }}
                                        />
                                        <span className="absolute top-2 right-2 bg-indigo-600 text-white text-xs px-2.5 py-1 rounded-full font-semibold shadow">
                                            {category}
                                        </span>
                                    </div>
                                    <div className="p-4 flex-1 flex flex-col justify-between">
                                        <div>
                                            <h2 className="text-lg font-bold text-gray-800 line-clamp-1">{name}</h2>
                                            <p className="text-indigo-600 font-extrabold text-lg mt-1">{formatRupiah(price)}</p>
                                            <p className="text-gray-600 text-sm mt-2 line-clamp-2">{description}</p>
                                        </div>
                                        <div className="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                                            <span>Stok: <strong className={stock > 0 ? 'text-green-600' : 'text-red-600'}>{stock}</strong></span>
                                            <span className="bg-gray-100 px-2 py-1 rounded">ID: {id}</span>
                                        </div>
                                    </div>
                                </div>
                            );
                        })}
                    </div>
                )}
            </div>
        </div>
    );
}
