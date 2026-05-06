<x-filament-panels::page>
    <div x-data="{ activeTab: 'hero' }" class="space-y-6">
        {{-- Tab Navigation --}}
        <div class="flex flex-wrap gap-2 border-b border-gray-200 dark:border-gray-700 pb-3">
            <button @click="activeTab = 'hero'" :class="activeTab === 'hero' ? 'bg-primary-500 text-white' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                🏔️ Hero Section
            </button>
            <button @click="activeTab = 'sections'" :class="activeTab === 'sections' ? 'bg-primary-500 text-white' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                📝 Page Sections
            </button>
            <button @click="activeTab = 'contact'" :class="activeTab === 'contact' ? 'bg-primary-500 text-white' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                📞 Contact & Social
            </button>
            <button @click="activeTab = 'seo'" :class="activeTab === 'seo' ? 'bg-primary-500 text-white' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                🔍 SEO & Analytics
            </button>
        </div>

        {{-- Hero Tab --}}
        <div x-show="activeTab === 'hero'" x-transition>
            <form wire:submit="saveHero">
                {{ $this->heroForm }}
                <div class="mt-6">
                    <x-filament::button type="submit">Save Hero Settings</x-filament::button>
                </div>
            </form>
        </div>

        {{-- Sections Tab --}}
        <div x-show="activeTab === 'sections'" x-transition>
            <form wire:submit="saveSections">
                {{ $this->sectionsForm }}
                <div class="mt-6">
                    <x-filament::button type="submit">Save Section Content</x-filament::button>
                </div>
            </form>
        </div>

        {{-- Contact Tab --}}
        <div x-show="activeTab === 'contact'" x-transition>
            <form wire:submit="saveContact">
                {{ $this->contactForm }}
                <div class="mt-6">
                    <x-filament::button type="submit">Save Contact Info</x-filament::button>
                </div>
            </form>
        </div>

        {{-- SEO Tab --}}
        <div x-show="activeTab === 'seo'" x-transition>
            <form wire:submit="saveSeo">
                {{ $this->seoForm }}
                <div class="mt-6">
                    <x-filament::button type="submit">Save SEO Settings</x-filament::button>
                </div>
            </form>
        </div>
    </div>
</x-filament-panels::page>
