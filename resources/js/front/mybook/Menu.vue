<template>
    <div class="row">
        <div class="col-md-12">
            <div class="welcome-section sub-header">
                <h1 class="page-title">Я и мои книги</h1>
            </div>
        </div>
  <CardMenu   v-for="mybook in mybooks"
     :card="mybook"
     :toRoute="{
                name: 'mybook-post',
                params: { slug: mybook.slug }
            }"
     imageFolder="categoryMenu/mybook"/>
      
    </div>
</template>

<script>
import axios from 'axios';
import ResponsiveImage from '../ResponsiveImage.vue';
import CardMenu from '../CardMenu.vue';

export default {
    name: 'Menu',

    mounted() {
        this.GetMyBook();
        console.log('Menu component mounted.');
    },

    components: { ResponsiveImage,
        CardMenu,
     },
    data() {
        return {
            mybooks: [],
            imageUrl: '',
            imageName: '',
            slug: ''
        }
    },
    methods: {
        async GetMyBook() {
            try {
                const response = await axios.get('/api/mybook');
                if (!response.data) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                this.mybooks = response.data.data;
                //this.MyBooks = response.data;
                console.log('получено:', this.mybooks);
            } catch (error) {
                console.error('Error fetching mybooks:', error);
            }
        }
    }
} 
</script>
