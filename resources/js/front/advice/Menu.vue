<template>
    <div class="row">
        <div class="col-md-12">
            <div class="welcome-section sub-header">
                <h1 class="page-title">Советы и полезности</h1>
            </div>
        </div>
     <CardMenu   v-for="advice in advices"
     :card="advice"
     :toRoute="{
                name: 'advice-post',
                params: { slug: advice.slug }
            }"
     imageFolder="categoryMenu/advice"/>
           
    </div>
</template>

<script>
import axios from 'axios';
import ResponsiveImage from '../ResponsiveImage.vue';
import CardMenu from '../CardMenu.vue';
export default {
    name: 'Menu',

    mounted() {
        this.GetAdvices();
        console.log('Menu component mounted.');
    },

    components: { ResponsiveImage,
        CardMenu,
     },
    data() {
        return {
            advices: [],
        }
    },
    methods: {
        async GetAdvices() {
            try {
                const response = await axios.get('/api/advice');
                if (!response.data) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                } 
                this.advices = response.data.data;
                console.table(this.advices);
            } catch (error) {
                console.error('Error fetching advices:', error);
            }
        }
    }
} 
</script>
