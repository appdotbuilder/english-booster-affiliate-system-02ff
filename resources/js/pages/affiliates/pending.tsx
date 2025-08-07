import React from 'react';
import { Head, Link } from '@inertiajs/react';

interface AffiliateProfile {
    status: string;
    created_at: string;
    notes?: string;
}

interface Props {
    status: string;
    profile: AffiliateProfile;
    [key: string]: unknown;
}

export default function AffiliatesPending({ status, profile }: Props) {
    const getStatusInfo = () => {
        switch (status) {
            case 'pending':
                return {
                    icon: '⏳',
                    title: 'Application Under Review',
                    message: 'Your affiliate application is being reviewed by our admin team.',
                    color: 'yellow',
                    actionText: 'We typically review applications within 24-48 hours.'
                };
            case 'rejected':
                return {
                    icon: '❌',
                    title: 'Application Not Approved',
                    message: 'Unfortunately, your affiliate application was not approved at this time.',
                    color: 'red',
                    actionText: 'You can reapply after addressing the concerns mentioned below.'
                };
            case 'deactivated':
                return {
                    icon: '🚫',
                    title: 'Account Deactivated',
                    message: 'Your affiliate account has been temporarily deactivated.',
                    color: 'gray',
                    actionText: 'Please contact our support team for more information.'
                };
            default:
                return {
                    icon: '⏳',
                    title: 'Status Update',
                    message: 'Your affiliate account status has been updated.',
                    color: 'blue',
                    actionText: ''
                };
        }
    };

    const statusInfo = getStatusInfo();

    const getColorClasses = (color: string) => {
        const colors = {
            yellow: {
                bg: 'bg-yellow-50 dark:bg-yellow-900/20',
                border: 'border-yellow-200 dark:border-yellow-800',
                text: 'text-yellow-800 dark:text-yellow-200',
                button: 'bg-yellow-100 text-yellow-800 hover:bg-yellow-200'
            },
            red: {
                bg: 'bg-red-50 dark:bg-red-900/20',
                border: 'border-red-200 dark:border-red-800',
                text: 'text-red-800 dark:text-red-200',
                button: 'bg-red-100 text-red-800 hover:bg-red-200'
            },
            gray: {
                bg: 'bg-gray-50 dark:bg-gray-800',
                border: 'border-gray-200 dark:border-gray-700',
                text: 'text-gray-800 dark:text-gray-200',
                button: 'bg-gray-100 text-gray-800 hover:bg-gray-200'
            },
            blue: {
                bg: 'bg-blue-50 dark:bg-blue-900/20',
                border: 'border-blue-200 dark:border-blue-800',
                text: 'text-blue-800 dark:text-blue-200',
                button: 'bg-blue-100 text-blue-800 hover:bg-blue-200'
            }
        };
        return colors[color as keyof typeof colors] || colors.blue;
    };

    const colorClasses = getColorClasses(statusInfo.color);

    return (
        <>
            <Head title="Affiliate Application Status" />
            <div className="min-h-screen bg-gray-50 dark:bg-gray-900 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
                <div className="max-w-md w-full">
                    <div className="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8 text-center">
                        {/* Status Icon */}
                        <div className="text-6xl mb-6">
                            {statusInfo.icon}
                        </div>

                        {/* Status Title */}
                        <h1 className="text-2xl font-bold text-gray-900 dark:text-white mb-4">
                            {statusInfo.title}
                        </h1>

                        {/* Status Message */}
                        <p className="text-gray-600 dark:text-gray-300 mb-6">
                            {statusInfo.message}
                        </p>

                        {/* Status Badge */}
                        <div className={`inline-flex items-center px-4 py-2 rounded-full text-sm font-medium mb-6 ${colorClasses.bg} ${colorClasses.border} ${colorClasses.text} border`}>
                            Status: {status.charAt(0).toUpperCase() + status.slice(1)}
                        </div>

                        {/* Application Details */}
                        <div className="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-6">
                            <div className="text-sm text-gray-600 dark:text-gray-300">
                                <p className="mb-2">
                                    <strong>Application submitted:</strong> {new Date(profile.created_at).toLocaleDateString()}
                                </p>
                                {profile.notes && (
                                    <div className="mt-4">
                                        <strong>Admin notes:</strong>
                                        <p className="mt-1 p-3 bg-white dark:bg-gray-800 rounded border">
                                            {profile.notes}
                                        </p>
                                    </div>
                                )}
                            </div>
                        </div>

                        {/* Action Text */}
                        {statusInfo.actionText && (
                            <p className="text-sm text-gray-500 dark:text-gray-400 mb-6">
                                {statusInfo.actionText}
                            </p>
                        )}

                        {/* Actions */}
                        <div className="space-y-3">
                            {status === 'rejected' && (
                                <Link
                                    href={route('affiliates.create')}
                                    className="block w-full px-4 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition-colors"
                                >
                                    🔄 Reapply as Affiliate
                                </Link>
                            )}
                            
                            <Link
                                href={route('dashboard')}
                                className="block w-full px-4 py-3 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-semibold rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors"
                            >
                                ← Back to Dashboard
                            </Link>
                        </div>

                        {/* Contact Support */}
                        <div className="mt-8 pt-6 border-t">
                            <p className="text-sm text-gray-600 dark:text-gray-300 mb-2">
                                Need help or have questions?
                            </p>
                            <div className="text-sm text-gray-500 dark:text-gray-400">
                                📱 082231050500 | 📧 Contact support | 📘 @kampunginggrisbooster
                            </div>
                        </div>
                    </div>

                    {/* Additional Info for Pending Status */}
                    {status === 'pending' && (
                        <div className="mt-6 bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm">
                            <h3 className="font-semibold text-gray-900 dark:text-white mb-4">
                                ⏰ While you wait...
                            </h3>
                            <div className="space-y-3 text-sm text-gray-600 dark:text-gray-300">
                                <div className="flex items-start">
                                    <span className="mr-3">📚</span>
                                    <div>
                                        <strong>Explore Programs:</strong>
                                        <p>Browse our English programs to plan your promotion strategy</p>
                                    </div>
                                </div>
                                <div className="flex items-start">
                                    <span className="mr-3">💡</span>
                                    <div>
                                        <strong>Prepare Your Network:</strong>
                                        <p>Think about your audience and how you'll promote our programs</p>
                                    </div>
                                </div>
                                <div className="flex items-start">
                                    <span className="mr-3">📱</span>
                                    <div>
                                        <strong>Follow Us:</strong>
                                        <p>Stay updated with @kampunginggrisbooster for news and tips</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    )}
                </div>
            </div>
        </>
    );
}