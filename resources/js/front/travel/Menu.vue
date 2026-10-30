<template>
    <div class="row">
        <div class="col-md-12">
            <div class="welcome-section sub-header">
                <h1 class="page-title">Наши путешествия</h1>
            </div>
        </div>
        <CardMenu   v-for="travel in travels"
     :card="travel"
     :toRoute="{
                name: 'travel-choice-post',
                params: { slug: travel.slug },
                  query: { type: travel.type }
            }"
     imageFolder="categoryMenu/travel"/>
           
    </div>
   
</template>

<script>
import axios from 'axios';
import ResponsiveImage from '../ResponsiveImage.vue';
import CardMenu from '../CardMenu.vue';
import { type } from 'jquery';
export default {
    name: 'Menu',

    mounted() {
        this.GetTravels();
        console.log('Menu component mounted.');
    },

    components: { ResponsiveImage,
        CardMenu
     },
    data() {
        return {
            travels: [],
            imageUrl: '',
            imageName: '',
            imageExten: '',
            slug: '',
            type: ''
        }
    },
    methods: {
        async GetTravels() {
            try {
                const response = await axios.get('/api/travel');
                if (!response.data) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                console.log('Fetched travel data:', response.data);
                this.travels = response.data.data;
                console.table('travel:', this.travels);
            } catch (error) {
                console.error('Error fetching travels:', error);
            }
        }
    }
} 
</script>
