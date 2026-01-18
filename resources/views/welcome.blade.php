<x-layout>
    <main class="min-h-screen pt-24 pb-12 px-4">
        <div class="max-w-4xl mx-auto">
            <!-- Hero Section -->
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold mb-4 gradient-text">کۆمەڵگای بیرکردنەوە</h1>
                <p class="text-lg text-gray-300 max-w-2xl mx-auto">
                    هزرە گرنگەکانی خۆت لەگەڵ ئەوانی تر هاوبەش بکە و لە بیرکردنەوەکانیان فێربە
                </p>
            </div>

            <!-- Main Thought Card -->
            <div class="glass-card rounded-2xl p-8 mb-8">
                <div class="flex items-start gap-4 mb-6">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-purple-500 to-blue-600 flex items-center justify-center">
                        <i class="fas fa-brain text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold mb-1">هزرێکی گرنگ</h3>
                        <p class="text-sm text-gray-400">نووسەر: ئەحمەد</p>
                    </div>
                    <span class="mr-auto text-sm text-gray-400">٢ کاتژمێر لەمەوپێش</span>
                </div>
                
                <div class="mb-8">
                    <div class="textarea-style rounded-xl p-6 min-h-[200px] text-gray-200 leading-relaxed">
                        "گەورەترین قازانج لە ژیان دا ئەوەیە کە بتوانیت کاریگەریت هەبێت لەسەر ژیانی کەسانی تر بە باشتر کردنی، نەک بە کێشە دروستکردن. هەمیشە هەوڵبدە ڕۆشنبیر بیت بۆ ئەوانەی لە چوارچێوەتدا دەژین."
                    </div>
                </div>

                <!-- Reactions -->
                <div class="flex flex-wrap gap-4 mb-8">
                    <div class="reaction-btn flex items-center gap-3 px-5 py-3 rounded-xl glass-card cursor-pointer" onclick="handleReaction('heart')">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-500/20 to-rose-500/20 flex items-center justify-center">
                            <span class="text-xl">❤️</span>
                        </div>
                        <div>
                            <p class="font-semibold">حەز</p>
                            <p id="heart-count" class="text-sm text-gray-400">0</p>
                        </div>
                    </div>
                    
                    <div class="reaction-btn flex items-center gap-3 px-5 py-3 rounded-xl glass-card cursor-pointer" onclick="handleReaction('thinking')">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500/20 to-cyan-500/20 flex items-center justify-center">
                            <span class="text-xl">🤔</span>
                        </div>
                        <div>
                            <p class="font-semibold">بیرکردنەوە</p>
                            <p id="thinking-count" class="text-sm text-gray-400">0</p>
                        </div>
                    </div>
                    
                    <div class="reaction-btn flex items-center gap-3 px-5 py-3 rounded-xl glass-card cursor-pointer" onclick="handleReaction('fire')">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-orange-500/20 to-yellow-500/20 flex items-center justify-center">
                            <span class="text-xl">🔥</span>
                        </div>
                        <div>
                            <p class="font-semibold">سووتان</p>
                            <p id="fire-count" class="text-sm text-gray-400">0</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add Comment Section -->
            <div class="glass-card rounded-2xl p-8 mb-8">
                <h3 class="text-xl font-bold mb-6 flex items-center gap-2">
                    <i class="fas fa-comment-alt gradient-text"></i>
                    هزرەکەت لێرە بنووسە
                </h3>
                
                <div class="space-y-4">
                    <textarea 
                        placeholder="هزر و بیرکردنەوەکانی خۆت لێرە بنووسە..." 
                        class="w-full textarea-style rounded-xl p-4 h-32 resize-none"
                    ></textarea>
                    
                    <div class="flex justify-end">
                        <button class="submit-btn px-8 py-3 rounded-xl font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-paper-plane"></i>
                            ناردن
                        </button>
                    </div>
                </div>
            </div>

            <!-- Comments Section -->
            <div class="glass-card rounded-2xl p-8">
                <h3 class="text-xl font-bold mb-6 flex items-center gap-2">
                    <i class="fas fa-comments gradient-text"></i>
                    هزرەکان (٣)
                </h3>
                
                <div class="space-y-6" id="comments">
                    <!-- Comment 1 -->
                    <div class="pb-6 border-b border-white/10">
                        <div class="flex items-start gap-4 mb-4">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-green-500 to-teal-600"></div>
                            <div class="flex-1">
                                <h4 class="font-bold">سارا</h4>
                                <p class="text-sm text-gray-400">١ کاتژمێر لەمەوپێش</p>
                            </div>
                        </div>
                        <p class="text-gray-300 pr-14">زۆر ڕاست دەکەیت! منیش پێم وایە هەر خەڵکێک دەتوانێت کاریگەری باش هەبێت لەسەر کەسانی تر، تەنها بە خۆشەویستی و ڕێز لێنان.</p>
                    </div>
                    
                    <!-- Comment 2 -->
                    <div class="pb-6 border-b border-white/10">
                        <div class="flex items-start gap-4 mb-4">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600"></div>
                            <div class="flex-1">
                                <h4 class="font-bold">عەلی</h4>
                                <p class="text-sm text-gray-400">٣ کاتژمێر لەمەوپێش</p>
                            </div>
                        </div>
                        <p class="text-gray-300 pr-14">سوپاس بۆ ئەم هزرە گرنگە. بەڕاستی ئێمە پێویستە هەوڵبدەین ڕۆشنبیر بین لە کۆمەڵگادا.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        const counts = {
            heart: 0,
            thinking: 0,
            fire: 0
        };
        
        const activeReactions = {
            heart: false,
            thinking: false,
            fire: false
        };
        
        function handleReaction(type) {
            const btn = event.currentTarget;
            
            if (activeReactions[type]) {
                // Remove reaction
                counts[type]--;
                btn.classList.remove('active');
                activeReactions[type] = false;
            } else {
                // Add reaction
                counts[type]++;
                btn.classList.add('active');
                activeReactions[type] = true;
            }
            
            // Update count display
            document.getElementById(`${type}-count`).textContent = counts[type];
            
            // Add animation effect
            const emoji = btn.querySelector('.w-10');
            emoji.style.transform = 'scale(1.3)';
            setTimeout(() => {
                emoji.style.transform = 'scale(1)';
            }, 300);
        }
        
        // Comment submission
        document.querySelector('.submit-btn').addEventListener('click', function() {
            const textarea = document.querySelector('textarea');
            const comment = textarea.value.trim();
            
            if (comment) {
                // In a real app, you would send this to a server
                alert('سوپاس بۆ هزرەکەت! لە کاتی خۆیدا دیاری دەبێت.');
                textarea.value = '';
                textarea.focus();
            } else {
                alert('تکایە هزرەکەت بنووسە پێش ناردن.');
            }
        });
    </script>
</x-layout>