<!--Sidebar-->
<aside id="sidebar" class="bg-side-nav w-1/2 md:w-1/6 lg:w-1/6 border-r border-side-nav hidden md:block lg:block">

    <ul class="list-reset flex flex-col">
        <li class=" w-full h-full py-3 px-2 border-b border-light-border bg-white">
            <a href="{{ route('admin.dashboard') }}"
                class="font-sans font-hairline hover:font-normal text-sm text-nav-item no-underline">
                <ion-icon name="bar-chart-sharp"></ion-icon>
                Dashboard
                <span><ion-icon name="chevron-forward-sharp" class="float-right"></ion-icon></span>
            </a>
        </li>
        
        <li class="w-full h-full py-3 px-2 border-b border-light-border">
            <a href="{{ route('admin.vincular-filhos.index') }}"
                class="font-sans font-hairline hover:font-normal text-sm text-nav-item no-underline">
                <ion-icon name="code-download-outline"></ion-icon>
                Vincular filhos
                <span><ion-icon name="chevron-forward-sharp" class="float-right"></ion-icon></span>
            </a>
        </li>
        <li class="w-full h-full py-3 px-2 border-b border-light-border">
            <a href="{{ route('admin.classe-aluno.index') }}"
                class="font-sans font-hairline hover:font-normal text-sm text-nav-item no-underline">
                <ion-icon name="accessibility-outline"></ion-icon>
                Classe de Alunos
                <span><ion-icon name="chevron-forward-sharp" class="float-right"></ion-icon></span>
            </a>
        </li>
        <li class="w-full h-full py-3 px-2 border-b border-light-border">
            <a href="{{ route('admin.contratos.index') }}"
                class="font-sans font-hairline hover:font-normal text-sm text-nav-item no-underline">
                <ion-icon name="accessibility-outline"></ion-icon>
                Contratos
                <span><ion-icon name="chevron-forward-sharp" class="float-right"></ion-icon></span>
            </a>
        </li>
    <!--
        <li class="w-full h-full py-3 px-2 border-b border-light-border">
            <a href="ui.html"
            class="font-sans font-hairline hover:font-normal text-sm text-nav-item no-underline">
            <i class="fab fa-uikit float-left mx-2"></i>
            Ui components
            <span><i class="fa fa-angle-right float-right"></i></span>
            </a>
        </li>
        <li class="w-full h-full py-3 px-2 border-b border-300-border">
            <a href="modals.html" class="font-sans font-hairline hover:font-normal text-sm text-nav-item no-underline">
                <i class="fas fa-square-full float-left mx-2"></i>
                Modals
                <span><i class="fa fa-angle-right float-right"></i></span>
            </a>
        </li>
        <li class="w-full h-full py-3 px-2">
            <a href="#"
            class="font-sans font-hairline hover:font-normal text-sm text-nav-item no-underline">
            <i class="far fa-file float-left mx-2"></i>
            Pages
            <span><i class="fa fa-angle-down float-right"></i></span>
        </a>
        <ul class="list-reset -mx-2 bg-white-medium-dark">
            <li class="border-t mt-2 border-light-border w-full h-full px-2 py-3">
                <a href="login.html"
                class="mx-4 font-sans font-hairline hover:font-normal text-sm text-nav-item no-underline">
                Login Page
                <span><i class="fa fa-angle-right float-right"></i></span>
            </a>
        </li>
        <li class="border-t border-light-border w-full h-full px-2 py-3">
            <a href="register.html"
            class="mx-4 font-sans font-hairline hover:font-normal text-sm text-nav-item no-underline">
            Register Page
            <span><i class="fa fa-angle-right float-right"></i></span>
        </a>
    </li>
    <li class="border-t border-light-border w-full h-full px-2 py-3">
        <a href="404.html"
        class="mx-4 font-sans font-hairline hover:font-normal text-sm text-nav-item no-underline">
        404 Page
        <span><i class="fa fa-angle-right float-right"></i></span>
    </a>
    </li>
    </ul>
    </li>
    -->
    </ul>

</aside>
<!--/Sidebar-->