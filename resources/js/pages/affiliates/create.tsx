import React from 'react';
import { Head, useForm } from '@inertiajs/react';

interface AffiliateFormData {
    phone: string;
    address: string;
    bank_name: string;
    bank_account_number: string;
    bank_account_name: string;
    [key: string]: string;
}

export default function CreateAffiliate() {
    const { data, setData, post, processing, errors } = useForm<AffiliateFormData>({
        phone: '',
        address: '',
        bank_name: '',
        bank_account_number: '',
        bank_account_name: '',
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        post(route('affiliates.store'));
    };

    return (
        <>
            <Head title="Apply as Affiliate" />
            <div className="min-h-screen bg-gray-50 dark:bg-gray-900 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
                <div className="max-w-2xl w-full">
                    <div className="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8">
                        {/* Header */}
                        <div className="text-center mb-8">
                            <h1 className="text-3xl font-bold text-gray-900 dark:text-white">
                                🎯 Apply as Affiliate Partner
                            </h1>
                            <p className="text-gray-600 dark:text-gray-300 mt-2">
                                Join our affiliate program and start earning commissions by promoting English Booster programs
                            </p>
                        </div>

                        {/* Benefits */}
                        <div className="grid md:grid-cols-3 gap-4 mb-8 p-4 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg">
                            <div className="text-center">
                                <div className="text-2xl mb-2">💰</div>
                                <h3 className="font-semibold text-gray-900 dark:text-white text-sm">High Commissions</h3>
                                <p className="text-xs text-gray-600 dark:text-gray-300">Up to 30% on programs</p>
                            </div>
                            <div className="text-center">
                                <div className="text-2xl mb-2">🎯</div>
                                <h3 className="font-semibold text-gray-900 dark:text-white text-sm">Custom Tools</h3>
                                <p className="text-xs text-gray-600 dark:text-gray-300">Referral links & codes</p>
                            </div>
                            <div className="text-center">
                                <div className="text-2xl mb-2">📊</div>
                                <h3 className="font-semibold text-gray-900 dark:text-white text-sm">Real-time Tracking</h3>
                                <p className="text-xs text-gray-600 dark:text-gray-300">Performance dashboard</p>
                            </div>
                        </div>

                        {/* Form */}
                        <form onSubmit={handleSubmit} className="space-y-6">
                            <div>
                                <label className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    📱 Phone Number *
                                </label>
                                <input
                                    type="tel"
                                    value={data.phone}
                                    onChange={(e) => setData('phone', e.target.value)}
                                    placeholder="e.g., 081234567890"
                                    className="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                                    required
                                />
                                {errors.phone && (
                                    <p className="text-red-500 text-sm mt-1">{errors.phone}</p>
                                )}
                            </div>

                            <div>
                                <label className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    📍 Full Address *
                                </label>
                                <textarea
                                    value={data.address}
                                    onChange={(e) => setData('address', e.target.value)}
                                    placeholder="Your complete address including city and postal code"
                                    rows={3}
                                    className="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                                    required
                                />
                                {errors.address && (
                                    <p className="text-red-500 text-sm mt-1">{errors.address}</p>
                                )}
                            </div>

                            <div className="border-t pt-6">
                                <h3 className="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                                    🏦 Bank Account Information
                                </h3>
                                <p className="text-sm text-gray-600 dark:text-gray-300 mb-4">
                                    This information will be used for commission payments
                                </p>

                                <div className="grid md:grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Bank Name *
                                        </label>
                                        <select
                                            value={data.bank_name}
                                            onChange={(e) => setData('bank_name', e.target.value)}
                                            className="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                                            required
                                        >
                                            <option value="">Select Bank</option>
                                            <option value="BCA">BCA</option>
                                            <option value="Mandiri">Mandiri</option>
                                            <option value="BRI">BRI</option>
                                            <option value="BNI">BNI</option>
                                            <option value="CIMB Niaga">CIMB Niaga</option>
                                            <option value="Danamon">Danamon</option>
                                            <option value="Permata">Permata</option>
                                            <option value="Other">Other</option>
                                        </select>
                                        {errors.bank_name && (
                                            <p className="text-red-500 text-sm mt-1">{errors.bank_name}</p>
                                        )}
                                    </div>

                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Account Number *
                                        </label>
                                        <input
                                            type="text"
                                            value={data.bank_account_number}
                                            onChange={(e) => setData('bank_account_number', e.target.value)}
                                            placeholder="e.g., 1234567890"
                                            className="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                                            required
                                        />
                                        {errors.bank_account_number && (
                                            <p className="text-red-500 text-sm mt-1">{errors.bank_account_number}</p>
                                        )}
                                    </div>
                                </div>

                                <div className="mt-4">
                                    <label className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Account Holder Name *
                                    </label>
                                    <input
                                        type="text"
                                        value={data.bank_account_name}
                                        onChange={(e) => setData('bank_account_name', e.target.value)}
                                        placeholder="Name as it appears on your bank account"
                                        className="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                                        required
                                    />
                                    {errors.bank_account_name && (
                                        <p className="text-red-500 text-sm mt-1">{errors.bank_account_name}</p>
                                    )}
                                </div>
                            </div>

                            {/* Terms */}
                            <div className="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                <h4 className="font-semibold text-gray-900 dark:text-white mb-2">
                                    ✅ What happens next?
                                </h4>
                                <ul className="text-sm text-gray-600 dark:text-gray-300 space-y-1">
                                    <li>• Your application will be reviewed by our admin team</li>
                                    <li>• You'll receive an email notification about approval status</li>
                                    <li>• Once approved, you can start creating referral codes and links</li>
                                    <li>• Commissions are calculated automatically on confirmed enrollments</li>
                                </ul>
                            </div>

                            {/* Submit Button */}
                            <div className="flex justify-center">
                                <button
                                    type="submit"
                                    disabled={processing}
                                    className="w-full md:w-auto px-8 py-4 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                                >
                                    {processing ? (
                                        <div className="flex items-center justify-center">
                                            <div className="animate-spin rounded-full h-5 w-5 border-b-2 border-white mr-2"></div>
                                            Submitting Application...
                                        </div>
                                    ) : (
                                        '🚀 Submit Application'
                                    )}
                                </button>
                            </div>
                        </form>

                        {/* Contact Info */}
                        <div className="mt-8 pt-6 border-t text-center">
                            <p className="text-sm text-gray-600 dark:text-gray-300 mb-2">
                                Have questions about the affiliate program?
                            </p>
                            <div className="text-sm text-gray-500 dark:text-gray-400">
                                📱 082231050500 | 📧 Contact us | 📘 @kampunginggrisbooster
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}