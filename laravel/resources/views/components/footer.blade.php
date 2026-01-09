{{-- 
    FOOTER COMPONENT
    Displayed at the bottom of every page.
    Contains branding, copyright info, and legal links.
--}}
<footer class="bg-gray-900 text-white py-8 mt-12 border-t border-green-800">
    {{-- Container: Uses Flexbox to switch layout from column (mobile) to row (desktop) --}}
    <div class="container mx-auto px-6 flex flex-col md:flex-row justify-between items-center">
        
        {{-- Branding & Copyright Section --}}
        <div class="mb-4 md:mb-0 text-center md:text-left">
            <h2 class="text-xl font-bold text-green-500">Course d'Orientation</h2>
            <p class="text-gray-400 text-sm mt-1">
                {{-- Dynamic Year: Uses PHP date function to automatically update the copyright year --}}
                &copy; {{ date('Y') }} Tous droits réservés.
            </p>
        </div>

        {{-- Footer Navigation Links --}}
        <div class="flex gap-6 text-sm text-gray-300">
            <a href="#" class="hover:text-green-400 transition">Mentions Légales</a>
            <a href="#" class="hover:text-green-400 transition">Contact</a>
            <a href="#" class="hover:text-green-400 transition">Règlement</a>
        </div>
        
    </div>
</footer>