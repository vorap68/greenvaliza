const routesAuthFront = [
    // роуты для подключ компон ogi register
    {
          path: '/login-front',
        name: 'LoginFront',
       component: () => import('../authenticate/LoginFront.vue'),
    },
    
    {
          path: '/register-front',
        name: 'RegisterFront',
       component: () => import('../authenticate/RegisterFront.vue'),
    },

    {
          path: '/auth-comment-form',
        name: 'AuthCommentForm',
       component: () => import('../comments/AuthCommentForm.vue'),
    },

   ]
export default routesAuthFront;