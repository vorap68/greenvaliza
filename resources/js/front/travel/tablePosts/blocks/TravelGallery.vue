<template>
  <table v-if="images && images.length" width="90%" align="center">
    <tbody>
      <tr v-for="(img, index) in images" :key="index"    class="gallery-row"
    :class="{ 'gallery-row-hidden': index > 0 }">
        <td class="gallery-td" align="center">
          <img :src="img" loading="lazy" decoding="async" />
        </td>
      </tr>
    </tbody>
  </table>
</template>

<script>
export default {
  name: 'TravelGallery',

  props: {
    /**
     * @type {Array} images - массив URL изображений для отображения в галерее (2 фото)
     */
    images: {
      type: Array,
      required: true
    }
  }
};
</script>

<style scoped>
.gallery-td img { 
  width: 100%;
  max-width: 100%;
  height: auto;
  display: block;
  margin: 0 auto;
}

/* отступ между изображениями (как margin-top: 20px) */
tr+tr .gallery-td img {
  margin-top: 20px;
}

@media (max-width: 600px) {
    .gallery-row-hidden {
        display: none;
    }
}
</style>
