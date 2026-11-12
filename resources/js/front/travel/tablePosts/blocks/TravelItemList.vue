<template>
  <!-- ВНЕШНЯЯ ТАБЛИЦА С ФОНОМ -->
  <table class="travel-items-wrapper" width="90%" border="1" align="center" :style="{
    backgroundImage: `url(${header.background})`
      ? `url(${header.background})`
      : null
  }">
    <tbody>
      <tr>
        <td class="items-wrapper-cell">

          <!-- ВНУТРЕННЯЯ ТАБЛИЦА -->
          <table class="travel-items-table" width="85%" border="0" align="center" style="border-spacing: 3px; border-collapse: separate;">
            <tbody>
              <!-- /**
              * Здесь цикл обращений к каждому элементу из массива items, который передается в компонент.
              * Для каждого элемента создается строка таблицы, которая состоит из трех ячеек:
              * 1. Левая ячейка, которая содержит изображение,
              * 2. Центральная ячейка, которая содержит заголовок элемента, который может быть ссылкой, если у элемента
              есть slug,
              * 3. Правая ячейка, которая содержит изображение.
              * Фон каждой ячейки может быть задан индивидуально через свойство background элемента,
              * или по умолчанию будет использоваться светло-желтый цвет #FDF5E6, если background не указан.
              */ -->
              <tr v-for="(item, i) in items" :key="i" class="travel-item-row">
                <td class="item-image-cell" :style="{ backgroundColor: item.background || '#FDF5E6' }">
                  <img :src="item.left_image" />
                </td>

                <td class="item-title-cell" align="center" :style="{
                  backgroundColor: item.background || '#FDF5E6'
                }">
                  <em>
                    <strong>
                      <span  class="item-title">
                        <!-- /**
                        * Cсылка на страницу путешествия, final-пост
                        */ -->
                        <router-link v-if="item.slug" :to="`/travel/final/${item.slug}`">
                          {{ item.title }}
                        </router-link>
                        <span v-else>
                          {{ item.title }}
                        </span>
                      </span>
                    </strong>
                  </em>
                </td>

                <!-- Правая фотография -->
                <td class="item-right-image-cell" :style="{ backgroundColor: item.background || '#FDF5E6' }">
                  <img :src="item.right_image" />
                </td>
              </tr>
            </tbody>
          </table>

        </td>
      </tr>
    </tbody>
  </table>
</template>

<script>
export default {
  name: 'TravelItemList',

  props: {
    items: Array,
    header: {
      type: Object,
      required: true
    }
  }
};
</script>

<style scoped>
.travel-items-table {
    width: 85%;
    table-layout: fixed;
    border-spacing: 3px;
    border-collapse: separate;
}
.item-image-cell,
.item-right-image-cell {
    width: 38.2%;
}

img {
  width: 100%;
  height: auto;
  display: block;
}

span {
  font-family: 'PT Serif';
}

.travel-item-row td {
  vertical-align: middle;
}

.item-title {
    font-size: x-large;
}

@media (max-width: 990px) and (min-width: 761px) {
    .item-title {
        font-size: 18px;
    }
}

@media (max-width: 850px) and (min-width: 761px) {
    .item-title {
        font-size: 16px;
    }

}

@media (max-width: 760px) {

  /* Строка превращается в вертикальную структуру */
  .travel-item-row {
    display: flex;
    flex-direction: column;
  }

  /* Левая фотография */
  .item-image-cell {
    display: block;
    width: 100% !important;
    box-sizing: border-box;
  }

  /* Название под фотографией */
  .item-title-cell {
    display: block;
    width: 100% !important;
    box-sizing: border-box;
    text-align: center;
    border-bottom: 2px solid #999;
    padding: 12px;
  }

  /* Правая фотография исчезает */
  .item-right-image-cell {
    display: none;
  }

  /* Внутренняя таблица занимает всю доступную ширину */
  .travel-item-row img {
    width: 100%;
    height: auto;
  }
}
</style>
