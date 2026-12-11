async function login(){

    const email = document.querySelector('#email-input').value;
    const password = document.querySelector('#password-input').value;

    let response = await fetch('/api/login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
        body: JSON.stringify({
            email: email,
            password: password,
        }),
    });

    const body = await response.json();

    localStorage.setItem('token', body.data.token);
}

const form = document.querySelector('#login-form'); //сюда мы получили форму (нашли по id)

form.addEventListener('submit', function (event){ //в форме мы вызываем слушатель на событие клика кнопки button (в button у нас тип submit)
    event.preventDefault(); //Отменяем стандартное действие браузера при клике на кнопку (в нашем случае по клике на кнопку перезагружается страница, а мы это действие отменяем)
    login(); //Вызываем функцию login
});
