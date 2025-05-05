<div>
    <!-- The only way to do great work is to love what you do. - Steve Jobs -->
</div>

<div class="mt-28 flex">
    <aside id="sidebar" class="bg-side-nav w-1/2 md:w-1/6 lg:w-1/6 border-r border-side-nav hidden md:block lg:block">
        <ul class="list-reset flex flex-col">
            <li class="w-full h-full py-3 px-2 border-b border-light-border bg-white">
                <a href="{{ route('admin.dashboard') }}"
                   class="font-sans font-hairline hover:font-normal text-sm text-nav-item no-underline">
                    <ion-icon name="bar-chart-sharp"></ion-icon>
                    Dashboard
                    <span><ion-icon name="chevron-forward-sharp" class="float-right"></ion-icon></span>
                </a>
            </li>
        </ul>

        <ul class="list-reset flex flex-col">
            <li class="w-full h-full py-3 px-2 border-b border-light-border bg-white">
                <a href="{{ route('admin.vincular-filhos.index') }}"
                   class="font-sans font-hairline hover:font-normal text-sm text-nav-item no-underline">
                    <ion-icon name="code-download-outline"></ion-icon>
                    Vincular filhos
                    <span><ion-icon name="chevron-forward-sharp" class="float-right"></ion-icon></span>
                </a>
            </li>
        </ul>
    </aside>

    
</div>