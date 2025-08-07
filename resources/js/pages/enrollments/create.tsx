import React from 'react';
import { Head, useForm } from '@inertiajs/react';

interface Program {
    id: number;
    name: string;
    type: string;
    category: string;
    location?: string;
    duration?: string;
    description?: string;
    price: string;
}

interface EnrollmentFormData {
    student_name: string;
    student_email: string;
    student_phone: string;
    student_address: string;
    program_id: string;
    referral_code: string;
    [key: string]: string;
}

interface Props {
    programs: Program[];
    referralCode?: string;
    [key: string]: unknown;
}

export default function CreateEnrollment({ programs, referralCode = '' }: Props) {
    const { data, setData, post, processing, errors } = useForm<EnrollmentFormData>({
        student_name: '',
        student_email: '',
        student_phone: '',
        student_address: '',
        program_id: '',
        referral_code: referralCode,
    });

    const selectedProgram = programs.find(p => p.id.toString() === data.program_id);

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        post(route('enroll.store'));
    };

    const getProgramIcon = (type: string) => {
        switch (type) {
            case 'online': return '💻';
            case 'offline': return '🏕️';
            case 'group': return '👥';
            case 'branch': return '🏢';
            default: return '📚';
        }
    };

    return (
        <>
            <Head title="Enroll in English Booster Program" />
            <div className="min-h-screen bg-gray-50 dark:bg-gray-900 py-12 px-4 sm:px-6 lg:px-8">
                <div className="max-w-4xl mx-auto">
                    {/* Header */}
                    <div className="text-center mb-8">
                        <h1 className="text-3xl font-bold text-gray-900 dark:text-white mb-4">
                            📝 Enroll in English Booster Program
                        </h1>
                        <p className="text-gray-600 dark:text-gray-300">
                            Join thousands of students improving their English with our proven programs
                        </p>
                        {referralCode && (
                            <div className="mt-4 inline-flex items-center px-4 py-2 bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-200 rounded-lg">
                                🎯 Using referral code: <strong className="ml-1 font-mono">{referralCode}</strong>
                            </div>
                        )}
                    </div>

                    <div className="grid lg:grid-cols-3 gap-8">
                        {/* Enrollment Form */}
                        <div className="lg:col-span-2">
                            <div className="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
                                <form onSubmit={handleSubmit} className="space-y-6">
                                    {/* Program Selection */}
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                                            📚 Select Program *
                                        </label>
                                        <div className="grid gap-3">
                                            {programs.map((program) => (
                                                <label key={program.id} className={`relative flex items-center p-4 border rounded-lg cursor-pointer hover:border-indigo-300 transition-colors ${
                                                    data.program_id === program.id.toString() 
                                                        ? 'border-indigo-500 bg-indigo-50 dark:bg-indigo-900/20' 
                                                        : 'border-gray-200 dark:border-gray-700'
                                                }`}>
                                                    <input
                                                        type="radio"
                                                        name="program_id"
                                                        value={program.id}
                                                        checked={data.program_id === program.id.toString()}
                                                        onChange={(e) => setData('program_id', e.target.value)}
                                                        className="sr-only"
                                                    />
                                                    <div className="flex items-center w-full">
                                                        <div className="text-2xl mr-4">
                                                            {getProgramIcon(program.type)}
                                                        </div>
                                                        <div className="flex-1">
                                                            <div className="flex items-center justify-between">
                                                                <h3 className="font-semibold text-gray-900 dark:text-white">
                                                                    {program.name}
                                                                </h3>
                                                                <span className="text-lg font-bold text-indigo-600">
                                                                    Rp {Number(program.price).toLocaleString('id-ID')}
                                                                </span>
                                                            </div>
                                                            <div className="flex items-center gap-2 mt-1">
                                                                <span className="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300">
                                                                    {program.category}
                                                                </span>
                                                                {program.location && (
                                                                    <span className="text-xs text-gray-500">📍 {program.location}</span>
                                                                )}
                                                                {program.duration && (
                                                                    <span className="text-xs text-gray-500">⏱️ {program.duration}</span>
                                                                )}
                                                            </div>
                                                            {program.description && (
                                                                <p className="text-sm text-gray-600 dark:text-gray-300 mt-2 line-clamp-2">
                                                                    {program.description}
                                                                </p>
                                                            )}
                                                        </div>
                                                    </div>
                                                </label>
                                            ))}
                                        </div>
                                        {errors.program_id && (
                                            <p className="text-red-500 text-sm mt-1">{errors.program_id}</p>
                                        )}
                                    </div>

                                    {/* Student Information */}
                                    <div className="border-t pt-6">
                                        <h3 className="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                                            👤 Student Information
                                        </h3>
                                        
                                        <div className="grid md:grid-cols-2 gap-4">
                                            <div>
                                                <label className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    Full Name *
                                                </label>
                                                <input
                                                    type="text"
                                                    value={data.student_name}
                                                    onChange={(e) => setData('student_name', e.target.value)}
                                                    placeholder="Enter your full name"
                                                    className="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                                                    required
                                                />
                                                {errors.student_name && (
                                                    <p className="text-red-500 text-sm mt-1">{errors.student_name}</p>
                                                )}
                                            </div>

                                            <div>
                                                <label className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    Email Address *
                                                </label>
                                                <input
                                                    type="email"
                                                    value={data.student_email}
                                                    onChange={(e) => setData('student_email', e.target.value)}
                                                    placeholder="your.email@example.com"
                                                    className="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                                                    required
                                                />
                                                {errors.student_email && (
                                                    <p className="text-red-500 text-sm mt-1">{errors.student_email}</p>
                                                )}
                                            </div>
                                        </div>

                                        <div className="mt-4">
                                            <label className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                📱 Phone Number *
                                            </label>
                                            <input
                                                type="tel"
                                                value={data.student_phone}
                                                onChange={(e) => setData('student_phone', e.target.value)}
                                                placeholder="081234567890"
                                                className="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                                                required
                                            />
                                            {errors.student_phone && (
                                                <p className="text-red-500 text-sm mt-1">{errors.student_phone}</p>
                                            )}
                                        </div>

                                        <div className="mt-4">
                                            <label className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                📍 Address
                                            </label>
                                            <textarea
                                                value={data.student_address}
                                                onChange={(e) => setData('student_address', e.target.value)}
                                                placeholder="Your complete address (optional)"
                                                rows={3}
                                                className="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                                            />
                                            {errors.student_address && (
                                                <p className="text-red-500 text-sm mt-1">{errors.student_address}</p>
                                            )}
                                        </div>
                                    </div>

                                    {/* Referral Code */}
                                    <div className="border-t pt-6">
                                        <h3 className="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                                            🎯 Referral Code
                                        </h3>
                                        <div>
                                            <label className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                Have a referral code? (Optional)
                                            </label>
                                            <input
                                                type="text"
                                                value={data.referral_code}
                                                onChange={(e) => setData('referral_code', e.target.value.toUpperCase())}
                                                placeholder="Enter referral code"
                                                className="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-700 dark:text-white font-mono"
                                            />
                                            {errors.referral_code && (
                                                <p className="text-red-500 text-sm mt-1">{errors.referral_code}</p>
                                            )}
                                            <p className="text-sm text-gray-600 dark:text-gray-300 mt-1">
                                                Using a referral code may give you special benefits and helps support our affiliate partners
                                            </p>
                                        </div>
                                    </div>

                                    {/* Submit Button */}
                                    <div className="border-t pt-6">
                                        <button
                                            type="submit"
                                            disabled={processing || !data.program_id}
                                            className="w-full px-6 py-4 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                                        >
                                            {processing ? (
                                                <div className="flex items-center justify-center">
                                                    <div className="animate-spin rounded-full h-5 w-5 border-b-2 border-white mr-2"></div>
                                                    Submitting Enrollment...
                                                </div>
                                            ) : (
                                                '🚀 Complete Enrollment'
                                            )}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        {/* Sidebar */}
                        <div className="space-y-6">
                            {/* Selected Program Details */}
                            {selectedProgram && (
                                <div className="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
                                    <h3 className="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                                        📋 Program Details
                                    </h3>
                                    <div className="space-y-3">
                                        <div>
                                            <span className="text-sm font-medium text-gray-500 dark:text-gray-400">Program:</span>
                                            <p className="font-semibold text-gray-900 dark:text-white">{selectedProgram.name}</p>
                                        </div>
                                        <div>
                                            <span className="text-sm font-medium text-gray-500 dark:text-gray-400">Price:</span>
                                            <p className="text-2xl font-bold text-indigo-600">
                                                Rp {Number(selectedProgram.price).toLocaleString('id-ID')}
                                            </p>
                                        </div>
                                        {selectedProgram.location && (
                                            <div>
                                                <span className="text-sm font-medium text-gray-500 dark:text-gray-400">Location:</span>
                                                <p className="text-gray-900 dark:text-white">{selectedProgram.location}</p>
                                            </div>
                                        )}
                                        {selectedProgram.duration && (
                                            <div>
                                                <span className="text-sm font-medium text-gray-500 dark:text-gray-400">Duration:</span>
                                                <p className="text-gray-900 dark:text-white">{selectedProgram.duration}</p>
                                            </div>
                                        )}
                                    </div>
                                </div>
                            )}

                            {/* English Booster Info */}
                            <div className="bg-indigo-600 text-white rounded-lg p-6">
                                <h3 className="font-semibold mb-4">📍 English Booster</h3>
                                <div className="space-y-2 text-sm">
                                    <p>📍 Jl. Asparaga No.100 Tegalsari, Tulungrejo, Pare, Kediri</p>
                                    <p>📱 082231050500</p>
                                    <p>📘 @kampunginggrisbooster</p>
                                </div>
                            </div>

                            {/* Help Section */}
                            <div className="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
                                <h3 className="font-semibold text-gray-900 dark:text-white mb-4">❓ Need Help?</h3>
                                <div className="space-y-3 text-sm text-gray-600 dark:text-gray-300">
                                    <p>💬 Contact us via WhatsApp at 082231050500</p>
                                    <p>📧 Send us an email for detailed inquiries</p>
                                    <p>📘 Follow @kampunginggrisbooster for updates</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}