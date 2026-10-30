<template>
    <div class="row">
        <div class="col-md-12">
            <div class="welcome-section sub-header">
                <h1 class="page-title">Путеводители</h1>
            </div>
        </div>
        <CardMenu   v-for="guide in guides"
     :card="guide"
     :toRoute="{
                name: 'guide-post',
                params: { slug: guide.slug }
            }"
     imageFolder="categoryMenu/guide"/>
           
    </div>
  
</template>

<script>
import axios from 'axios';
import ResponsiveImage from '../ResponsiveImage.vue';
import CardMenu from '../CardMenu.vue';

export default {
    name: 'Menu',

    mounted() {
        this.Getguide();
        console.log('Menu component mounted.');
    },

    components: { ResponsiveImage ,
        CardMenu
    },
    data() {
        return {
            guides: [],
            imageUrl: '',
            imageName: '',
            imageExten: '',
            slug: ''
        }
    },
    methods: {
        async Getguide() {
            try {
                const response = await axios.get('/api/guide');
                if (!response.data) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                console.log('Response data:', response.data);
                this.guides = response.data.data;
                console.table(this.guides);
            } catch (error) {
                console.error('Error fetching guide:', error);
            }
        }
    }
} 
</script>
<style>

</style>
