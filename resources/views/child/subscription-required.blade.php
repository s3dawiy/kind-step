<x-child-layout>
    <div class="min-h-[80vh] flex items-center justify-center p-4">
        <div class="max-w-md w-full bg-white dark:bg-gray-800 rounded-3xl shadow-xl overflow-hidden border-4 border-yellow-400 text-center relative">
            
            <div class="absolute top-0 left-0 w-full h-32 bg-yellow-400 -z-10 rounded-t-2xl"></div>
            
            <div class="p-8 pt-16">
                <div class="w-32 h-32 bg-white dark:bg-gray-700 rounded-full flex items-center justify-center text-6xl shadow-xl mx-auto -mt-24 mb-6 border-4 border-yellow-400">
                    👑
                </div>
                
                <h2 class="text-3xl font-black text-gray-900 dark:text-white mb-4">Premium Access Required!</h2>
                
                <p class="text-lg text-gray-600 dark:text-gray-300 mb-8 font-medium">
                    Oops! It looks like your subscription has expired or hasn't been set up yet. 
                    <br><br>
                    Please ask your parent to unlock these activities for you so you can keep learning and playing!
                </p>
                
                <div class="space-y-4">
                    <a href="{{ route('child.dashboard') }}" class="block w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-black text-xl rounded-2xl shadow-lg transition-transform transform hover:-translate-y-1">
                        Return to Dashboard
                    </a>
                </div>
            </div>
            
        </div>
    </div>
</x-child-layout>
