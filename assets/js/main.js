function show_register() {
    document.getElementsByClassName('registercc')[0].className = 'col registercc'
    document.getElementsByClassName('registercc')[1].className = 'row registercc'
    document.getElementsByClassName('logincc')[0].className = 'col logincc active'
    document.getElementsByClassName('logincc')[1].className = 'row logincc hide'
    document.getElementById('submit').name = 'movie_register'
    document.getElementById('submit').innerHTML = 'Register'
}

function show_login() {
    document.getElementsByClassName('registercc')[0].className = 'col registercc active'
    document.getElementsByClassName('registercc')[1].className = 'row registercc hide'
    document.getElementsByClassName('logincc')[0].className = 'col logincc'
    document.getElementsByClassName('logincc')[1].className = 'row logincc'
    document.getElementById('submit').name = 'movie_login'
    document.getElementById('submit').innerHTML = 'Log in'
}


function mymodalclose() {     
document.getElementsByClassName('mymodalcontainer')[0].style.animation = 'mymodal_out_animation 1s 1'
setTimeout(() => {
    location.href = './index.php'
}, 300);
}


try {
    document.querySelector('.myasbtn').addEventListener('click', ()=>{
        document.querySelector('.advanced_search').classList.toggle('show')
    })
} catch (error) {
    
}

try {
    document.querySelector('.mymodalclose').addEventListener('click', ()=>{mymodalclose()}) 
} catch (error) {
    
}

function filechange() {
    x = document.getElementById('change_img_input').files[0]
    console.log(x)
    document.getElementById('change_img').setAttribute('src', URL.createObjectURL(x))
}

try {
    document.querySelector('#change_img_input').addEventListener('change', (event)=>{
        filechange()
    })
}catch(error){}


// cover image
function filechangecover() {
    x = document.getElementById('change_img_input_cover').files[0]
    console.log(x)
    document.getElementById('change_img_cover').setAttribute('src', URL.createObjectURL(x))
}

try {
    document.querySelector('#change_img_input_cover').addEventListener('change', (event)=>{
        filechangecover()
    })
}catch(error){}

// localStorage.clear()
 /*  let utterance = new SpeechSynthesisUtterance('Hi, Raj')
            speechSynthesis.speak(utterance) */
       /*  button =document.querySelector('button')
        text = document.querySelector('textarea')
        button.addEventListener('click', ()=>{
            let utterance = new SpeechSynthesisUtterance(text.value)
            speechSynthesis.speak(utterance)
        }) */


// form_post = {}

// form_post = {}          
//        /*  form_post.title = 'google'
//         form_post['title'] = 'lion'
//         form_post['year'] = '2023' */
              
//         try {            
//             document.querySelector('input[name="title"]').addEventListener('input', (event)=> {
//                 form_post['title'] = document.querySelector('input[name="title"]').value
//                 console.log(document.querySelector('input[name="title"]').value)
//                 // console.log(form_post)
//                 localStorage.setItem('form', JSON.stringify(form_post))
//             })

//             document.querySelector('input[name="poster"]').addEventListener('change', (event)=> {
//                 form_post['poster'] = URL.createObjectURL(document.getElementById('change_img_input').files[0])
//                 localStorage.setItem('form', JSON.stringify(form_post))
//                 console.log(123)
//             })

           
//             if (localStorage.length > 0) {
//                x = JSON.parse(localStorage.getItem('form'))
//                try {
//                /*  document.querySelector('input[name="title"]').value = x.title */
//                document.getElementById('change_img').src = x.poster
                
//                } catch (error) {
                
//                }                
//             } 
//         } catch (error) {            
//         }