<template>
    <div class="col-sm-6 col-md-4">
        <article
            class="grid  post type-post status-publish format-standard has-post-thumbnail hentry guide-putevoditeli">
            <figure class="effect-smart">
                <a v-if="card.image" href="#" rel="bookmark" class="image-link">
                    <ResponsiveImage class="post-thumb lazyloaded" :folder="imageFolder" :id="card.id"
                        :imageName="card.imageName" />
                </a>
                <!-- PLACEHOLDER -->
                <a v-else href=" #" rel="bookmark" class="image-placeholder">
                    <span class="placeholder-text">
                        {{ card.title }}
                    </span>
                </a>
                <figcaption>
                    <router-link :to="toRoute">
                        {{ card.title }}
                    </router-link>
                    <h2 class="entry-title">

                        <a href="#" rel="bookmark">{{ card.title }}</a>
                    </h2>
                    <p>{{ card.description }}</p>
                </figcaption>
            </figure>
        </article>
    </div>
</template>

<script>
import ResponsiveImage from './ResponsiveImage.vue';

export default {
    name: 'CardMenu',

    components: { ResponsiveImage },

    props: {
        card: { type: Object, required: true },
        toRoute: { type: Object, required: true },
        imageFolder: { type: String, required: true }
    }
};
</script>