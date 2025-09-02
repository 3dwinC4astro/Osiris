@include('layout.nav')

<style>


#layoutSidenav_content {
        background: linear-gradient(to bottom,rgb(255, 255, 255),rgba(44, 66, 164, 0.59),rgb(174, 133, 212)); /* Mismo degradado */
    }

 
</style>


<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 mt-3"> 
            @include('dashboard.cards')
            @include('dashboard.programaaspirante')
        
           
            
           
        </div>
    </main>

</div>

