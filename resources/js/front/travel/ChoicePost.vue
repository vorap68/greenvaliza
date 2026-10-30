<template>
    <Suspense>
        <component :is="CurrentComponent" :slug="slug" />
    </Suspense>
</template>
<script>
import { defineAsyncComponent } from 'vue';


export default {
    name: 'travel-choice-post',
    components: {

    },

    props: {
        /**
         * slug поста, который используется для получения данных о посте и формирования пути к фоновому изображению.
         * В зависимости от типа поста (travel-table или travel-post) будет загружаться
         */
        slug: String,
        type: String
    },

    computed: {
        consoleLog() {
            console.log('PostView component loaded with slug:', this.slug, 'and type:', this.type);
        },

        //выбор компонента в зависимости от типа this.type либо меню-table либо пост-final
        CurrentComponent() {
            switch (this.type) {
                case 'tble':
                    console.log('Loading travel-table-post component for slug:', this.slug);
                    return defineAsyncComponent(() => import('./tablePosts/travel-table.vue'));
                case 'post':
                    console.log('Loading travel-post component for slug:', this.slug);
                    return defineAsyncComponent(() => import('./endPosts/travel-post.vue'));

            }

        }
    }
} 
</script>