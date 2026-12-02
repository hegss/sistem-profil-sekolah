@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'block w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-600 text-xs sm:text-sm focus:border-[#70282C] focus:ring-[#70282C] cursor-not-allowed']) }}>
