import React from 'react';
import { Head, Link } from '@inertiajs/react';


interface Program {
    id: number;
    name: string;
    type: string;
    category: string;
    price: string;
    description: string;
}

interface Props {
    programs?: Program[];
    [key: string]: unknown;
}



export default function Dashboard({ programs = [] }: Props) {
    return (
        <>
            <Head title="Dashboard" />
            <div className="min-h-screen bg-gray-50 dark:bg-gray-900">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    {/* Welcome Section */}
                    <div className="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 mb-8">
                        <h1 className="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                            🎯 Welcome to English Booster!
                        </h1>
                        <p className="text-gray-600 dark:text-gray-300 mb-4">
                            Ready to start your affiliate journey? Apply to become an affiliate partner and earn commissions promoting our English programs.
                        </p>
                        <Link
                            href={route('affiliates.create')}
                            className="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition-colors"
                        >
                            🚀 Apply as Affiliate Partner
                        </Link>
                    </div>

                    {/* Programs Section */}
                    <div className="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
                        <h2 className="text-xl font-semibold text-gray-900 dark:text-white mb-6">
                            📚 Available Programs
                        </h2>
                        <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                            {programs.map((program) => (
                                <div key={program.id} className="border dark:border-gray-700 rounded-lg p-4">
                                    <div className="flex items-center mb-3">
                                        <span className="text-2xl mr-3">
                                            {program.type === 'online' ? '💻' : 
                                             program.type === 'offline' ? '🏕️' : 
                                             program.type === 'group' ? '👥' : '🏢'}
                                        </span>
                                        <div>
                                            <h3 className="font-semibold text-gray-900 dark:text-white text-sm">
                                                {program.name}
                                            </h3>
                                            <span className="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300">
                                                {program.category}
                                            </span>
                                        </div>
                                    </div>
                                    <p className="text-gray-600 dark:text-gray-300 text-sm mb-3 line-clamp-2">
                                        {program.description}
                                    </p>
                                    <div className="flex justify-between items-center">
                                        <span className="text-lg font-bold text-indigo-600">
                                            Rp {Number(program.price).toLocaleString('id-ID')}
                                        </span>
                                        <span className="text-xs text-gray-500 capitalize">
                                            {program.type}
                                        </span>
                                    </div>
                                </div>
                            ))}
                        </div>

                        {programs.length === 0 && (
                            <div className="text-center py-12">
                                <div className="text-4xl mb-4">📚</div>
                                <h3 className="text-lg font-medium text-gray-900 dark:text-white mb-2">
                                    No programs available
                                </h3>
                                <p className="text-gray-500 dark:text-gray-400">
                                    Programs will appear here once they are added by administrators.
                                </p>
                            </div>
                        )}
                    </div>

                    {/* Call to Action */}
                    <div className="mt-8 bg-indigo-600 text-white rounded-lg p-6 text-center">
                        <h3 className="text-lg font-semibold mb-2">Ready to earn commissions?</h3>
                        <p className="mb-4 text-indigo-100">
                            Join our affiliate program and start promoting these amazing English learning programs!
                        </p>
                        <Link
                            href={route('affiliates.create')}
                            className="inline-flex items-center px-6 py-3 bg-white text-indigo-600 font-semibold rounded-lg hover:bg-indigo-50 transition-colors"
                        >
                            🎯 Become an Affiliate
                        </Link>
                    </div>
                </div>
            </div>
        </>
    );
}