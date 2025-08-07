import React from 'react';
import { type SharedData } from '@/types';
import { Head, Link, usePage } from '@inertiajs/react';

export default function Welcome() {
    const { auth } = usePage<SharedData>().props;

    return (
        <>
            <Head title="English Booster - Affiliate Marketing System">
                <link rel="preconnect" href="https://fonts.bunny.net" />
                <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
            </Head>
            <div className="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-gray-900 dark:to-gray-800">
                {/* Header */}
                <header className="bg-white dark:bg-gray-900 shadow-sm">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="flex justify-between items-center py-6">
                            <div className="flex items-center">
                                <div className="text-2xl font-bold text-indigo-600">📚 English Booster</div>
                                <div className="ml-4 text-sm text-gray-600 dark:text-gray-400">Affiliate Marketing System</div>
                            </div>
                            <nav className="flex items-center gap-4">
                                {auth.user ? (
                                    <Link
                                        href={route('dashboard')}
                                        className="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors"
                                    >
                                        Dashboard
                                    </Link>
                                ) : (
                                    <>
                                        <Link
                                            href={route('login')}
                                            className="text-gray-700 hover:text-indigo-600 dark:text-gray-300 dark:hover:text-indigo-400 transition-colors"
                                        >
                                            Log in
                                        </Link>
                                        <Link
                                            href={route('register')}
                                            className="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors"
                                        >
                                            Register
                                        </Link>
                                    </>
                                )}
                            </nav>
                        </div>
                    </div>
                </header>

                {/* Hero Section */}
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                    <div className="text-center mb-16">
                        <h1 className="text-4xl md:text-6xl font-bold text-gray-900 dark:text-white mb-6">
                            🚀 Join Our Affiliate Program
                        </h1>
                        <p className="text-xl text-gray-600 dark:text-gray-300 mb-8 max-w-3xl mx-auto">
                            Partner with English Booster and earn commissions by promoting our comprehensive English learning programs. 
                            Turn your network into income with attractive commission rates up to 30%!
                        </p>
                        <div className="flex flex-col sm:flex-row gap-4 justify-center">
                            {!auth.user && (
                                <>
                                    <Link
                                        href={route('register')}
                                        className="inline-flex items-center px-8 py-4 bg-indigo-600 text-white text-lg font-semibold rounded-xl hover:bg-indigo-700 transition-colors shadow-lg"
                                    >
                                        🎯 Become an Affiliate
                                    </Link>
                                    <Link
                                        href={route('login')}
                                        className="inline-flex items-center px-8 py-4 bg-white text-indigo-600 text-lg font-semibold rounded-xl hover:bg-gray-50 transition-colors shadow-lg border-2 border-indigo-600"
                                    >
                                        👤 Affiliate Login
                                    </Link>
                                </>
                            )}
                        </div>
                    </div>

                    {/* Features Grid */}
                    <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                        <div className="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-lg">
                            <div className="text-3xl mb-4">💰</div>
                            <h3 className="text-xl font-semibold text-gray-900 dark:text-white mb-2">High Commissions</h3>
                            <p className="text-gray-600 dark:text-gray-300">
                                Earn up to 30% commission on premium programs like our 3-month intensive camps and specialized courses.
                            </p>
                        </div>
                        <div className="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-lg">
                            <div className="text-3xl mb-4">📊</div>
                            <h3 className="text-xl font-semibold text-gray-900 dark:text-white mb-2">Real-time Dashboard</h3>
                            <p className="text-gray-600 dark:text-gray-300">
                                Track your referrals, commissions, and performance with our comprehensive affiliate dashboard.
                            </p>
                        </div>
                        <div className="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-lg">
                            <div className="text-3xl mb-4">🎯</div>
                            <h3 className="text-xl font-semibold text-gray-900 dark:text-white mb-2">Custom Referral Tools</h3>
                            <p className="text-gray-600 dark:text-gray-300">
                                Generate unique referral links and promo codes to maximize your marketing effectiveness.
                            </p>
                        </div>
                        <div className="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-lg">
                            <div className="text-3xl mb-4">🏆</div>
                            <h3 className="text-xl font-semibold text-gray-900 dark:text-white mb-2">Diverse Programs</h3>
                            <p className="text-gray-600 dark:text-gray-300">
                                Promote 20+ English programs including online courses, Pare camps, group programs, and branch classes.
                            </p>
                        </div>
                        <div className="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-lg">
                            <div className="text-3xl mb-4">⚡</div>
                            <h3 className="text-xl font-semibold text-gray-900 dark:text-white mb-2">Quick Approval</h3>
                            <p className="text-gray-600 dark:text-gray-300">
                                Fast affiliate application review process with dedicated admin support and transparent communication.
                            </p>
                        </div>
                        <div className="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-lg">
                            <div className="text-3xl mb-4">💳</div>
                            <h3 className="text-xl font-semibold text-gray-900 dark:text-white mb-2">Flexible Payouts</h3>
                            <p className="text-gray-600 dark:text-gray-300">
                                Multiple payment methods including bank transfers with secure and timely commission payouts.
                            </p>
                        </div>
                    </div>

                    {/* Program Categories */}
                    <div className="bg-white dark:bg-gray-800 rounded-xl p-8 shadow-lg mb-16">
                        <h2 className="text-3xl font-bold text-center text-gray-900 dark:text-white mb-8">
                            🎓 Programs You Can Promote
                        </h2>
                        <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                            <div className="text-center">
                                <div className="text-4xl mb-3">💻</div>
                                <h3 className="font-semibold text-gray-900 dark:text-white mb-2">Online Programs</h3>
                                <p className="text-sm text-gray-600 dark:text-gray-300">
                                    Kids, Teen, TOEFL, Private Tutoring, Speaking & Grammar Booster
                                </p>
                            </div>
                            <div className="text-center">
                                <div className="text-4xl mb-3">🏕️</div>
                                <h3 className="font-semibold text-gray-900 dark:text-white mb-2">Pare Camps</h3>
                                <p className="text-sm text-gray-600 dark:text-gray-300">
                                    2 weeks to 3 months intensive programs, TOEFL prep, RPL, Kapal Pesiar
                                </p>
                            </div>
                            <div className="text-center">
                                <div className="text-4xl mb-3">👥</div>
                                <h3 className="font-semibold text-gray-900 dark:text-white mb-2">Group Programs</h3>
                                <p className="text-sm text-gray-600 dark:text-gray-300">
                                    English Trip, Special English Day, Tutor Visit Programs
                                </p>
                            </div>
                            <div className="text-center">
                                <div className="text-4xl mb-3">🏢</div>
                                <h3 className="font-semibold text-gray-900 dark:text-white mb-2">Branch Classes</h3>
                                <p className="text-sm text-gray-600 dark:text-gray-300">
                                    Cilukba (TK), Hompimpa (SD), Hip Hip Hurray (SMP), Insight Out (SMA)
                                </p>
                            </div>
                        </div>
                    </div>

                    {/* Contact Info */}
                    <div className="bg-indigo-600 text-white rounded-xl p-8 text-center">
                        <h2 className="text-2xl font-bold mb-4">📍 English Booster</h2>
                        <div className="space-y-2 text-indigo-100">
                            <p>📍 Jl. Asparaga No.100 Tegalsari, Tulungrejo, Pare, Kediri</p>
                            <p>📱 082231050500</p>
                            <p>📘 @kampunginggrisbooster</p>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}