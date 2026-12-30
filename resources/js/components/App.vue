<template>
    <div v-if="article !== null" class="push-alert" role="alert">
        <button type="button" class="push-close" aria-label="Закрыть" @click="article = null">&times;</button>
        Добавлена новая статья
        <strong><a :href="`/articles/${article.id}`">{{ article.name }}</a></strong>
    </div>
</template>

<script>
export default {
    data() {
        return { article: null };
    },
    created() {
        // Echo не создаётся, пока в .env не заполнены ключи Pusher
        if (!window.Echo) {
            return;
        }

        window.Echo.channel('test').listen('NewArticleEvent', (event) => {
            this.article = event.article;
        });
    },
};
</script>
