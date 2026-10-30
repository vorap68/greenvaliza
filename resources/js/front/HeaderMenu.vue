```vue
<template>
    <header id="masthead" class="site-header" role="banner">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 header-column">
                    <div class="site-branding">

                        <!-- Название сайта -->
                        <div class="header-main">
                            <h1 class="site-title">
                                <a
                                    id="blogname"
                                    rel="home"
                                    href="/"
                                    title="Зеленый чемодан"
                                >
                                    Зеленый чемодан
                                </a>
                            </h1>

                            <!-- Помощь проекту -->
                            <div class="donate">
                                <a
                                    href="https://greenvaliza.co.ua/donate-sum/"
                                    class="donate-link"
                                >
                                    Помощь проекту
                                </a>
                            </div>
                        </div>

                        <!-- Слоган только от 1024px -->
                        <div class="header-slogan">
                            Если хотим мы напиться свободы — пакуй зеленый чемодан
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </header>
</template>

<script>
import { defineComponent } from 'vue';

export default defineComponent({
    name: 'HeaderMenu',
});
</script>

<style scoped>
.header-column {
    padding-top: 20px;
    padding-bottom: 20px;
}

.header-main {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
}

.site-title {
    margin: 0;
    font-size: 24px;
    text-transform: uppercase;
 }

.site-title a {
    color: white;
    text-decoration: none;
}

.donate {
    flex-shrink: 0;
}

.donate-link {
    display: inline-block;
    padding: 8px 12px;
    color: white;
    text-decoration: none;
    font-size: 20px;
     padding-top: 4px;
    padding-bottom: 4px;
}

.header-slogan {
    display: none;
    margin-top: -6px;
    line-height: 1.1;
}



@media (min-width: 1024px) {
    .header-main {
        display: block;
    }

   
    .site-title {
        margin-bottom: 0;
        padding-top: 10px;
    }

    .donate {
        display: flex;
        justify-content: flex-end;
        margin-top: -4px;
    }

  

    .header-slogan {
        display: block;
        color: white;
        font-size: 20px;
        text-align: left;
        margin-bottom: 10px;
    }

}

@media (max-width: 399.98px) {
    .header-main {
        gap: 6px;
    }

    .site-title {
        font-size: 18px;
    }

    .donate-link {
        font-size: 14px;
        padding: 6px 4px;
    }
}

@media (max-width: 1023.98px) {
    .header-column {
        padding-top: 26px;
        padding-bottom: 26px;
    }
}
</style>
