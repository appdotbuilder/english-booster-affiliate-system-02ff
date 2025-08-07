import React from 'react';
import { Head, Link } from '@inertiajs/react';

interface Stats {
    total_affiliates: number;
    pending_affiliates: number;
    approved_affiliates: number;
    total_programs: number;
    active_programs: number;
    total_enrollments: number;
    confirmed_enrollments: number;
    pending_enrollments: number;
    total_commissions: string;
    pending_commissions: string;
    paid_commissions: string;
}

interface Affiliate {
    id: number;
    user: {
        name: string;
        email: string;
    };
    created_at: string;
}

interface Enrollment {
    id: number;
    student_name: string;
    student_email: string;
    program: {
        name: string;
    };
    affiliate?: {
        name: string;
    };
    status: string;
    created_at: string;
}

interface Commission {
    id: number;
    affiliate: {
        name: string;
    };
    enrollment: {
        program: {
            name: string;
        };
    };
    commission_amount: string;
    created_at: string;
}

interface Props {
    stats: Stats;
    recent_affiliates: Affiliate[];
    recent_enrollments: Enrollment[];
    recent_commissions: Commission[];
    [key: string]: unknown;
}

export default function AdminDashboard({ 
    stats, 
    recent_affiliates, 
    recent_enrollments, 
    recent_commissions 
}: Props) {
    return (
        <>
            <Head title="Admin Dashboard" />
            <div className="min-h-screen bg-gray-50 dark:bg-gray-900">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    {/* Header */}
                    <div className="mb-8">
                        <h1 className="text-3xl font-bold text-gray-900 dark:text-white">
                            🏢 Admin Dashboard
                        </h1>
                        <p className="text-gray-600 dark:text-gray-300 mt-2">
                            Manage your affiliate program and monitor performance
                        </p>
                    </div>

                    {/* Stats Grid */}
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <div className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                            <div className="flex items-center">
                                <div className="text-3xl mr-4">👥</div>
                                <div>
                                    <p className="text-sm font-medium text-gray-500 dark:text-gray-400">Total Affiliates</p>
                                    <p className="text-3xl font-bold text-gray-900 dark:text-white">{stats.total_affiliates}</p>
                                    <p className="text-sm text-orange-600">
                                        {stats.pending_affiliates} pending approval
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                            <div className="flex items-center">
                                <div className="text-3xl mr-4">📚</div>
                                <div>
                                    <p className="text-sm font-medium text-gray-500 dark:text-gray-400">Programs</p>
                                    <p className="text-3xl font-bold text-gray-900 dark:text-white">{stats.total_programs}</p>
                                    <p className="text-sm text-green-600">
                                        {stats.active_programs} active
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                            <div className="flex items-center">
                                <div className="text-3xl mr-4">🎓</div>
                                <div>
                                    <p className="text-sm font-medium text-gray-500 dark:text-gray-400">Enrollments</p>
                                    <p className="text-3xl font-bold text-gray-900 dark:text-white">{stats.total_enrollments}</p>
                                    <p className="text-sm text-blue-600">
                                        {stats.confirmed_enrollments} confirmed
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                            <div className="flex items-center">
                                <div className="text-3xl mr-4">💰</div>
                                <div>
                                    <p className="text-sm font-medium text-gray-500 dark:text-gray-400">Commissions</p>
                                    <p className="text-2xl font-bold text-gray-900 dark:text-white">
                                        Rp {Number(stats.total_commissions).toLocaleString('id-ID')}
                                    </p>
                                    <p className="text-sm text-green-600">
                                        Rp {Number(stats.paid_commissions).toLocaleString('id-ID')} paid
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Quick Actions */}
                    <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                        <Link
                            href={route('affiliates.index')}
                            className="bg-indigo-600 text-white rounded-lg p-4 hover:bg-indigo-700 transition-colors text-center"
                        >
                            <div className="text-2xl mb-2">👥</div>
                            <div className="font-semibold">Manage Affiliates</div>
                        </Link>

                        <Link
                            href={route('programs.index')}
                            className="bg-green-600 text-white rounded-lg p-4 hover:bg-green-700 transition-colors text-center"
                        >
                            <div className="text-2xl mb-2">📚</div>
                            <div className="font-semibold">Manage Programs</div>
                        </Link>

                        <Link
                            href={route('enrollments.index')}
                            className="bg-blue-600 text-white rounded-lg p-4 hover:bg-blue-700 transition-colors text-center"
                        >
                            <div className="text-2xl mb-2">🎓</div>
                            <div className="font-semibold">View Enrollments</div>
                        </Link>

                        <Link
                            href={route('commissions.index')}
                            className="bg-purple-600 text-white rounded-lg p-4 hover:bg-purple-700 transition-colors text-center"
                        >
                            <div className="text-2xl mb-2">💰</div>
                            <div className="font-semibold">Manage Commissions</div>
                        </Link>
                    </div>

                    {/* Recent Activities */}
                    <div className="grid lg:grid-cols-3 gap-8">
                        {/* Pending Affiliates */}
                        <div className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                            <div className="flex items-center justify-between mb-4">
                                <h3 className="text-lg font-semibold text-gray-900 dark:text-white">
                                    ⏳ Pending Affiliates
                                </h3>
                                <Link
                                    href={route('affiliates.index', { status: 'pending' })}
                                    className="text-indigo-600 hover:text-indigo-700 text-sm font-medium"
                                >
                                    View all
                                </Link>
                            </div>
                            <div className="space-y-3">
                                {recent_affiliates.map((affiliate) => (
                                    <div key={affiliate.id} className="flex items-center justify-between py-2 border-b border-gray-200 dark:border-gray-700 last:border-b-0">
                                        <div>
                                            <p className="font-medium text-gray-900 dark:text-white text-sm">
                                                {affiliate.user.name}
                                            </p>
                                            <p className="text-gray-500 dark:text-gray-400 text-xs">
                                                {affiliate.user.email}
                                            </p>
                                        </div>
                                        <Link
                                            href={route('affiliates.show', affiliate.id)}
                                            className="text-indigo-600 hover:text-indigo-700 text-xs"
                                        >
                                            Review
                                        </Link>
                                    </div>
                                ))}
                                {recent_affiliates.length === 0 && (
                                    <p className="text-gray-500 dark:text-gray-400 text-sm text-center py-4">
                                        No pending applications
                                    </p>
                                )}
                            </div>
                        </div>

                        {/* Recent Enrollments */}
                        <div className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                            <div className="flex items-center justify-between mb-4">
                                <h3 className="text-lg font-semibold text-gray-900 dark:text-white">
                                    📝 Recent Enrollments
                                </h3>
                                <Link
                                    href={route('enrollments.index')}
                                    className="text-indigo-600 hover:text-indigo-700 text-sm font-medium"
                                >
                                    View all
                                </Link>
                            </div>
                            <div className="space-y-3">
                                {recent_enrollments.slice(0, 5).map((enrollment) => (
                                    <div key={enrollment.id} className="py-2 border-b border-gray-200 dark:border-gray-700 last:border-b-0">
                                        <p className="font-medium text-gray-900 dark:text-white text-sm">
                                            {enrollment.student_name}
                                        </p>
                                        <p className="text-gray-600 dark:text-gray-300 text-xs">
                                            {enrollment.program.name}
                                        </p>
                                        <div className="flex justify-between items-center mt-1">
                                            <span className={`inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ${
                                                enrollment.status === 'confirmed' 
                                                    ? 'bg-green-100 text-green-800' 
                                                    : enrollment.status === 'pending'
                                                    ? 'bg-yellow-100 text-yellow-800'
                                                    : 'bg-red-100 text-red-800'
                                            }`}>
                                                {enrollment.status}
                                            </span>
                                            {enrollment.affiliate && (
                                                <span className="text-xs text-gray-500">
                                                    via {enrollment.affiliate.name}
                                                </span>
                                            )}
                                        </div>
                                    </div>
                                ))}
                                {recent_enrollments.length === 0 && (
                                    <p className="text-gray-500 dark:text-gray-400 text-sm text-center py-4">
                                        No recent enrollments
                                    </p>
                                )}
                            </div>
                        </div>

                        {/* Pending Commissions */}
                        <div className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                            <div className="flex items-center justify-between mb-4">
                                <h3 className="text-lg font-semibold text-gray-900 dark:text-white">
                                    💰 Pending Commissions
                                </h3>
                                <Link
                                    href={route('commissions.index', { status: 'pending' })}
                                    className="text-indigo-600 hover:text-indigo-700 text-sm font-medium"
                                >
                                    View all
                                </Link>
                            </div>
                            <div className="space-y-3">
                                {recent_commissions.map((commission) => (
                                    <div key={commission.id} className="py-2 border-b border-gray-200 dark:border-gray-700 last:border-b-0">
                                        <div className="flex justify-between items-start">
                                            <div>
                                                <p className="font-medium text-gray-900 dark:text-white text-sm">
                                                    {commission.affiliate.name}
                                                </p>
                                                <p className="text-gray-600 dark:text-gray-300 text-xs">
                                                    {commission.enrollment.program.name}
                                                </p>
                                            </div>
                                            <div className="text-right">
                                                <p className="font-semibold text-green-600 text-sm">
                                                    Rp {Number(commission.commission_amount).toLocaleString('id-ID')}
                                                </p>
                                                <Link
                                                    href={route('commissions.show', commission.id)}
                                                    className="text-indigo-600 hover:text-indigo-700 text-xs"
                                                >
                                                    Review
                                                </Link>
                                            </div>
                                        </div>
                                    </div>
                                ))}
                                {recent_commissions.length === 0 && (
                                    <p className="text-gray-500 dark:text-gray-400 text-sm text-center py-4">
                                        No pending commissions
                                    </p>
                                )}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}