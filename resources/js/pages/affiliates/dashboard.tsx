import React from 'react';
import { Head, Link } from '@inertiajs/react';

interface Stats {
    total_referrals: number;
    confirmed_referrals: number;
    pending_referrals: number;
    total_commissions: string;
    pending_commissions: string;
    approved_commissions: string;
    paid_commissions: string;
    active_referral_codes: number;
}

interface Enrollment {
    id: number;
    student_name: string;
    student_email: string;
    program: {
        name: string;
    };
    status: string;
    program_price: string;
    created_at: string;
    commission?: {
        status: string;
        commission_amount: string;
    };
}

interface Commission {
    id: number;
    enrollment: {
        program: {
            name: string;
        };
    };
    commission_amount: string;
    status: string;
    created_at: string;
}

interface ReferralCode {
    id: number;
    code: string;
    type: string;
    usage_count: number;
    program?: {
        name: string;
    };
}

interface Program {
    id: number;
    name: string;
    type: string;
    category: string;
    price: string;
    commission_rate?: string;
}

interface AffiliateProfile {
    commission_rate: string;
    status: string;
}

interface Props {
    stats: Stats;
    recent_enrollments: Enrollment[];
    recent_commissions: Commission[];
    referral_codes: ReferralCode[];
    programs: Program[];
    affiliate_profile: AffiliateProfile;
    [key: string]: unknown;
}

export default function AffiliateDashboard({ 
    stats, 
    recent_enrollments, 
    recent_commissions, 
    referral_codes, 
    programs,
    affiliate_profile 
}: Props) {
    return (
        <>
            <Head title="Affiliate Dashboard" />
            <div className="min-h-screen bg-gray-50 dark:bg-gray-900">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    {/* Header */}
                    <div className="mb-8">
                        <h1 className="text-3xl font-bold text-gray-900 dark:text-white">
                            🎯 Affiliate Dashboard
                        </h1>
                        <p className="text-gray-600 dark:text-gray-300 mt-2">
                            Track your referrals, commissions, and performance
                        </p>
                    </div>

                    {/* Stats Grid */}
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <div className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                            <div className="flex items-center">
                                <div className="text-3xl mr-4">👥</div>
                                <div>
                                    <p className="text-sm font-medium text-gray-500 dark:text-gray-400">Total Referrals</p>
                                    <p className="text-3xl font-bold text-gray-900 dark:text-white">{stats.total_referrals}</p>
                                    <p className="text-sm text-green-600">
                                        {stats.confirmed_referrals} confirmed
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                            <div className="flex items-center">
                                <div className="text-3xl mr-4">💰</div>
                                <div>
                                    <p className="text-sm font-medium text-gray-500 dark:text-gray-400">Total Earnings</p>
                                    <p className="text-2xl font-bold text-gray-900 dark:text-white">
                                        Rp {Number(stats.total_commissions).toLocaleString('id-ID')}
                                    </p>
                                    <p className="text-sm text-green-600">
                                        Rp {Number(stats.paid_commissions).toLocaleString('id-ID')} paid
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                            <div className="flex items-center">
                                <div className="text-3xl mr-4">⏳</div>
                                <div>
                                    <p className="text-sm font-medium text-gray-500 dark:text-gray-400">Pending Commission</p>
                                    <p className="text-2xl font-bold text-gray-900 dark:text-white">
                                        Rp {Number(stats.pending_commissions).toLocaleString('id-ID')}
                                    </p>
                                    <p className="text-sm text-orange-600">
                                        {stats.pending_referrals} pending referrals
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                            <div className="flex items-center">
                                <div className="text-3xl mr-4">🏷️</div>
                                <div>
                                    <p className="text-sm font-medium text-gray-500 dark:text-gray-400">Active Codes</p>
                                    <p className="text-3xl font-bold text-gray-900 dark:text-white">{stats.active_referral_codes}</p>
                                    <p className="text-sm text-blue-600">
                                        {affiliate_profile.commission_rate}% base rate
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Quick Actions */}
                    <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                        <Link
                            href={route('referral-codes.create')}
                            className="bg-indigo-600 text-white rounded-lg p-4 hover:bg-indigo-700 transition-colors text-center"
                        >
                            <div className="text-2xl mb-2">➕</div>
                            <div className="font-semibold">Create Referral Code</div>
                        </Link>

                        <Link
                            href={route('my-referrals')}
                            className="bg-green-600 text-white rounded-lg p-4 hover:bg-green-700 transition-colors text-center"
                        >
                            <div className="text-2xl mb-2">👥</div>
                            <div className="font-semibold">View Referrals</div>
                        </Link>

                        <Link
                            href={route('my-commissions')}
                            className="bg-blue-600 text-white rounded-lg p-4 hover:bg-blue-700 transition-colors text-center"
                        >
                            <div className="text-2xl mb-2">💰</div>
                            <div className="font-semibold">My Commissions</div>
                        </Link>

                        <Link
                            href={route('referral-codes.index')}
                            className="bg-purple-600 text-white rounded-lg p-4 hover:bg-purple-700 transition-colors text-center"
                        >
                            <div className="text-2xl mb-2">🏷️</div>
                            <div className="font-semibold">Manage Codes</div>
                        </Link>
                    </div>

                    <div className="grid lg:grid-cols-3 gap-8">
                        {/* Active Referral Codes */}
                        <div className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                            <div className="flex items-center justify-between mb-4">
                                <h3 className="text-lg font-semibold text-gray-900 dark:text-white">
                                    🏷️ Active Referral Codes
                                </h3>
                                <Link
                                    href={route('referral-codes.index')}
                                    className="text-indigo-600 hover:text-indigo-700 text-sm font-medium"
                                >
                                    View all
                                </Link>
                            </div>
                            <div className="space-y-3">
                                {referral_codes.slice(0, 5).map((code) => (
                                    <div key={code.id} className="flex items-center justify-between py-2 border-b border-gray-200 dark:border-gray-700 last:border-b-0">
                                        <div>
                                            <p className="font-mono font-semibold text-gray-900 dark:text-white text-sm">
                                                {code.code}
                                            </p>
                                            <p className="text-gray-500 dark:text-gray-400 text-xs">
                                                {code.program?.name || 'General use'}
                                            </p>
                                        </div>
                                        <div className="text-right">
                                            <p className="text-sm font-medium text-gray-900 dark:text-white">
                                                {code.usage_count} uses
                                            </p>
                                            <span className="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                {code.type}
                                            </span>
                                        </div>
                                    </div>
                                ))}
                                {referral_codes.length === 0 && (
                                    <div className="text-center py-4">
                                        <p className="text-gray-500 dark:text-gray-400 text-sm mb-3">
                                            No referral codes yet
                                        </p>
                                        <Link
                                            href={route('referral-codes.create')}
                                            className="text-indigo-600 hover:text-indigo-700 text-sm font-medium"
                                        >
                                            Create your first code
                                        </Link>
                                    </div>
                                )}
                            </div>
                        </div>

                        {/* Recent Referrals */}
                        <div className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                            <div className="flex items-center justify-between mb-4">
                                <h3 className="text-lg font-semibold text-gray-900 dark:text-white">
                                    👥 Recent Referrals
                                </h3>
                                <Link
                                    href={route('my-referrals')}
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
                                            {enrollment.commission && (
                                                <span className="text-xs font-medium text-green-600">
                                                    Rp {Number(enrollment.commission.commission_amount).toLocaleString('id-ID')}
                                                </span>
                                            )}
                                        </div>
                                    </div>
                                ))}
                                {recent_enrollments.length === 0 && (
                                    <p className="text-gray-500 dark:text-gray-400 text-sm text-center py-4">
                                        No referrals yet
                                    </p>
                                )}
                            </div>
                        </div>

                        {/* Recent Commissions */}
                        <div className="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                            <div className="flex items-center justify-between mb-4">
                                <h3 className="text-lg font-semibold text-gray-900 dark:text-white">
                                    💰 Recent Commissions
                                </h3>
                                <Link
                                    href={route('my-commissions')}
                                    className="text-indigo-600 hover:text-indigo-700 text-sm font-medium"
                                >
                                    View all
                                </Link>
                            </div>
                            <div className="space-y-3">
                                {recent_commissions.slice(0, 5).map((commission) => (
                                    <div key={commission.id} className="py-2 border-b border-gray-200 dark:border-gray-700 last:border-b-0">
                                        <div className="flex justify-between items-start">
                                            <div>
                                                <p className="text-gray-600 dark:text-gray-300 text-xs">
                                                    {commission.enrollment.program.name}
                                                </p>
                                                <span className={`inline-flex items-center px-2 py-1 rounded-full text-xs font-medium mt-1 ${
                                                    commission.status === 'paid' 
                                                        ? 'bg-green-100 text-green-800' 
                                                        : commission.status === 'approved'
                                                        ? 'bg-blue-100 text-blue-800'
                                                        : commission.status === 'pending'
                                                        ? 'bg-yellow-100 text-yellow-800'
                                                        : 'bg-red-100 text-red-800'
                                                }`}>
                                                    {commission.status}
                                                </span>
                                            </div>
                                            <div className="text-right">
                                                <p className="font-semibold text-green-600 text-sm">
                                                    Rp {Number(commission.commission_amount).toLocaleString('id-ID')}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                ))}
                                {recent_commissions.length === 0 && (
                                    <p className="text-gray-500 dark:text-gray-400 text-sm text-center py-4">
                                        No commissions yet
                                    </p>
                                )}
                            </div>
                        </div>
                    </div>

                    {/* Programs Available for Promotion */}
                    <div className="mt-8 bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                        <h3 className="text-lg font-semibold text-gray-900 dark:text-white mb-6">
                            🎯 Programs Available for Promotion
                        </h3>
                        <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                            {programs.slice(0, 6).map((program) => (
                                <div key={program.id} className="border dark:border-gray-700 rounded-lg p-4">
                                    <div className="flex items-center mb-3">
                                        <span className="text-2xl mr-3">
                                            {program.type === 'online' ? '💻' : 
                                             program.type === 'offline' ? '🏕️' : 
                                             program.type === 'group' ? '👥' : '🏢'}
                                        </span>
                                        <div>
                                            <h4 className="font-semibold text-gray-900 dark:text-white text-sm">
                                                {program.name}
                                            </h4>
                                            <span className="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300">
                                                {program.category}
                                            </span>
                                        </div>
                                    </div>
                                    <div className="flex justify-between items-center">
                                        <div>
                                            <span className="text-lg font-bold text-indigo-600">
                                                Rp {Number(program.price).toLocaleString('id-ID')}
                                            </span>
                                            <p className="text-xs text-green-600">
                                                {program.commission_rate || affiliate_profile.commission_rate}% commission
                                            </p>
                                        </div>
                                        <Link
                                            href={route('referral-codes.create', { program_id: program.id })}
                                            className="text-indigo-600 hover:text-indigo-700 text-xs font-medium"
                                        >
                                            Create Code
                                        </Link>
                                    </div>
                                </div>
                            ))}
                        </div>
                        {programs.length > 6 && (
                            <div className="text-center mt-4">
                                <p className="text-gray-500 dark:text-gray-400 text-sm">
                                    And {programs.length - 6} more programs available for promotion
                                </p>
                            </div>
                        )}
                    </div>
                </div>
            </div>
        </>
    );
}