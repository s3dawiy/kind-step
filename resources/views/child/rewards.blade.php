<x-child-layout>
    <x-slot name="header">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:.75rem;">
            <h1 style="font-size:clamp(1.2rem,4vw,1.6rem);font-weight:900;color:#1e1b4b;display:flex;align-items:center;gap:.4rem;margin:0;">
                🎁 Rewards Shop
            </h1>
            <div style="background:#fefce8;border:2.5px solid #fef08a;border-radius:1rem;padding:.5rem 1.25rem;display:flex;align-items:center;gap:.75rem;box-shadow:0 4px 0 rgba(253,224,71,.5);">
                <span style="font-size:2rem;" class="bounce-icon">🏆</span>
                <div>
                    <p style="font-size:.65rem;font-weight:900;color:#a16207;text-transform:uppercase;margin:0;">Your Balance</p>
                    <p style="font-size:1.4rem;font-weight:900;color:#854d0e;margin:0;line-height:1;">{{ $child->points }} <span style="font-size:1rem;">pts</span></p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="page-wrap">
        
        @if(session('success'))
            <div style="background:#dcfce7;border:2.5px solid #86efac;color:#166534;border-radius:1rem;padding:1rem 1.25rem;margin-bottom:1.5rem;font-weight:800;display:flex;align-items:center;gap:.5rem;" class="bounce-icon">
                <span style="font-size:1.5rem;">🎉</span> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background:#fee2e2;border:2.5px solid #fca5a5;color:#991b1b;border-radius:1rem;padding:1rem 1.25rem;margin-bottom:1.5rem;font-weight:800;display:flex;align-items:center;gap:.5rem;">
                <span style="font-size:1.5rem;">❌</span> {{ session('error') }}
            </div>
        @endif

        <p class="section-title" style="margin-bottom:1.5rem;color:#7c2d12;">🛒 Available Rewards</p>

        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.5rem;margin-bottom:3rem;">
            @foreach($rewards as $reward)
                <div class="kids-card" style="display:flex;flex-direction:column;border:4px solid transparent;transition:border-color .2s;position:relative;">
                    
                    {{-- Banner part --}}
                    <div style="height:120px;background:linear-gradient(135deg,#fde68a,#fcd34d);display:flex;align-items:center;justify-content:center;position:relative;">
                        <div style="width:80px;height:80px;background:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:3rem;box-shadow:0 6px 0 rgba(217,119,6,.2);position:absolute;bottom:-40px;border:4px solid #fef3c7;">
                            {{ $reward->icon === 'gift' ? '🎁' : ($reward->icon === 'star' ? '⭐' : '🏅') }}
                        </div>
                    </div>

                    <div style="padding:3.5rem 1.5rem 1.5rem;flex:1;display:flex;flex-direction:column;text-align:center;">
                        <h3 style="font-size:1.2rem;font-weight:900;color:#374151;margin:0 0 .5rem;">{{ $reward->title }}</h3>
                        <p style="font-size:.9rem;color:#6b7280;margin:0 0 1.5rem;font-weight:600;flex:1;">{{ $reward->description }}</p>
                        
                        <div style="background:#f9fafb;border-radius:1rem;padding:1rem;display:flex;align-items:center;justify-content:space-between;border:2px dashed #d1d5db;">
                            <span style="font-size:1.5rem;font-weight:900;color:#ea580c;">
                                {{ $reward->points_cost }}<span style="font-size:.8rem;color:#f97316;">pts</span>
                            </span>
                            
                            <form action="{{ route('child.rewards.redeem', $reward->id) }}" method="POST" style="margin:0;">
                                @csrf
                                <button type="submit" 
                                    class="btn-primary"
                                    style="padding:.6rem 1.2rem;font-size:.9rem;
                                    {{ $child->points < $reward->points_cost 
                                        ? 'background:#e5e7eb;color:#9ca3af;box-shadow:none;cursor:not-allowed;' 
                                        : 'background:linear-gradient(135deg,#f97316,#ea580c);color:#fff;' }}"
                                    {{ $child->points < $reward->points_cost ? 'disabled' : '' }}>
                                    Redeem
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <p class="section-title" style="margin-bottom:1.5rem;color:#1e3a8a;">📜 My Trophies</p>
        
        <div class="kids-card" style="overflow-x:auto;">
            <table style="width:100%;text-align:left;border-collapse:collapse;">
                <thead>
                    <tr style="background:#eff6ff;border-bottom:2.5px solid #dbeafe;">
                        <th style="padding:1rem 1.5rem;font-weight:900;color:#1e40af;text-transform:uppercase;font-size:.8rem;">Reward</th>
                        <th style="padding:1rem 1.5rem;font-weight:900;color:#1e40af;text-transform:uppercase;font-size:.8rem;">Cost</th>
                        <th style="padding:1rem 1.5rem;font-weight:900;color:#1e40af;text-transform:uppercase;font-size:.8rem;">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($myRewards as $redemption)
                        <tr style="border-bottom:1px solid #f3f4f6;">
                            <td style="padding:1.25rem 1.5rem;font-weight:800;color:#374151;display:flex;align-items:center;gap:.5rem;">
                                <span>🎁</span> {{ $redemption->reward->title }}
                            </td>
                            <td style="padding:1.25rem 1.5rem;">
                                <span style="background:#ffedd5;color:#c2410c;padding:.2rem .6rem;border-radius:.5rem;font-weight:900;font-size:.85rem;">
                                    {{ $redemption->reward->points_cost }} pts
                                </span>
                            </td>
                            <td style="padding:1.25rem 1.5rem;color:#9ca3af;font-size:.85rem;font-weight:700;">
                                {{ $redemption->redeemed_at->format('M d, Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="padding:3rem 1.5rem;text-align:center;">
                                <span style="font-size:3rem;display:block;margin-bottom:1rem;opacity:0.5;">🛒</span>
                                <p style="font-size:1.1rem;font-weight:800;color:#6b7280;margin:0;">No rewards redeemed yet.</p>
                                <p style="color:#aba389;font-weight:600;margin:0;">Keep playing to earn points! 🚀</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-child-layout>
