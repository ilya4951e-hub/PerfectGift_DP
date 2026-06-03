<?php
// test.php
$page_title = 'Подбор подарка - PerfectGift';
$page_description = 'Пройдите тест и получите персональные рекомендации подарков';

require_once 'includes/functions.php';
require_once 'includes/header.php';

$products = getProducts($pdo);
?>

<section class="test-hero"><div class="container"><h1>🎁 Найдите идеальный подарок</h1><p>Ответьте на 6 простых вопросов, и наш ИИ подберет для вас лучшие варианты</p></div></section>
<section class="test-main"><div class="container"><div class="test-card" id="testCard"></div></div></section>

<script>
const allProducts = <?= json_encode($products) ?>;

const testQuestions = [
    { id:1, question:"Кому выбираете подарок?", icon:"👤", options:[{value:"man",text:"Мужчине",icon:"👨"},{value:"woman",text:"Женщине",icon:"👩"},{value:"child",text:"Ребенку",icon:"👶"},{value:"parent",text:"Родителям",icon:"👴"}] },
    { id:2, question:"Какой повод?", icon:"🎉", options:[{value:"birthday",text:"День рождения",icon:"🎂"},{value:"newyear",text:"Новый год",icon:"🎄"},{value:"holiday",text:"Праздник",icon:"🌹"},{value:"justbecause",text:"Без повода",icon:"💝"}] },
    { id:3, question:"Какой бюджет?", icon:"💰", options:[{value:"budget1",text:"До 3000 ₽",icon:"💵",maxPrice:3000},{value:"budget2",text:"3000-10000 ₽",icon:"💰",maxPrice:10000},{value:"budget3",text:"10000-20000 ₽",icon:"💼",maxPrice:20000},{value:"budget4",text:"Более 20000 ₽",icon:"👑",maxPrice:100000}] },
    { id:4, question:"Интересы?", icon:"🎯", options:[{value:"tech",text:"Техника",icon:"📱",category:"Техника"},{value:"beauty",text:"Красота",icon:"💄",category:"Красота"},{value:"sport",text:"Спорт",icon:"⚽",category:"Спорт"},{value:"art",text:"Творчество",icon:"🎨",category:"Искусство"}] },
    { id:5, question:"Тип подарка?", icon:"🎁", options:[{value:"practical",text:"Практичный",icon:"🔧"},{value:"emotional",text:"Эмоции",icon:"🎢"},{value:"luxury",text:"Премиальный",icon:"💎"},{value:"creative",text:"Креативный",icon:"🎨"}] },
    { id:6, question:"Нужна упаковка?", icon:"🎀", options:[{value:"yes",text:"Да",icon:"🎁"},{value:"no",text:"Нет",icon:"📦"}] }
];

let userAnswers = [], currentQuestion = 0;

function initTest(){renderTest();}
function renderTest(){
    const testCard=document.getElementById('testCard');
    if(currentQuestion<testQuestions.length){
        const q=testQuestions[currentQuestion], progress=((currentQuestion+1)/testQuestions.length)*100, selectedValue=userAnswers[currentQuestion]?.value||null;
        testCard.innerHTML=`<div class="test-progress-bar"><div class="test-progress-fill" style="width:${progress}%"></div></div><div class="test-content"><div class="test-question-number">Вопрос ${currentQuestion+1} из ${testQuestions.length}</div><div class="test-question-text">${q.icon} ${q.question}</div><div class="test-options">${q.options.map(opt=>`<div class="test-option ${selectedValue===opt.value?'selected':''}" data-value="${opt.value}" onclick="selectAnswer('${opt.value}')"><div class="test-option-icon">${opt.icon}</div><div class="test-option-text">${opt.text}</div></div>`).join('')}</div><div class="test-navigation"><button class="nav-btn prev-btn" onclick="prevQuestion()" ${currentQuestion===0?'disabled':''}>← Назад</button><button class="nav-btn" onclick="nextQuestion()">${currentQuestion===testQuestions.length-1?'Получить подборку 🎁':'Далее →'}</button></div></div>`;
    }else{showResults();}
}
function selectAnswer(v){userAnswers[currentQuestion]={value:v,data:testQuestions[currentQuestion].options.find(o=>o.value===v)};document.querySelectorAll('.test-option').forEach(opt=>{opt.classList.remove('selected');if(opt.dataset.value===v)opt.classList.add('selected');});}
function nextQuestion(){if(!userAnswers[currentQuestion]){showNotification('Выберите ответ');return;}if(currentQuestion<testQuestions.length-1){currentQuestion++;renderTest();window.scrollTo({top:document.querySelector('.test-main').offsetTop-50,behavior:'smooth'});}else{currentQuestion++;renderTest();}}
function prevQuestion(){if(currentQuestion>0){currentQuestion--;renderTest();}}
function showResults(){
    const budget=userAnswers[2]?.data, interests=userAnswers[3]?.data, maxPrice=budget?.maxPrice||100000;
    let recommendations=allProducts.filter(p=>p.price<=maxPrice);
    if(interests?.category)recommendations=recommendations.filter(p=>p.category===interests.category);
    if(recommendations.length===0)recommendations=allProducts.slice(0,6);
    recommendations=recommendations.slice(0,6);
    document.getElementById('testCard').innerHTML=`<div class="test-results"><div class="result-percentage">🎉 Подборка готова!</div><div class="result-message">Мы подобрали для вас лучшие варианты подарков</div><div class="recommendations-title">✨ Персональные рекомендации</div><div class="recommendations-grid">${recommendations.map(p=>`<div class="recommendation-card"><a href="product.php?id=${p.id}" class="recommendation-image"><img src="${p.image}" alt="${p.name}" onerror="this.src='assets/images/placeholder.png'"></a><div class="recommendation-info"><div class="recommendation-category">${p.category}</div><div class="recommendation-name"><a href="product.php?id=${p.id}">${p.name}</a></div><div class="recommendation-price">${Number(p.price).toLocaleString()} ₽</div><button class="add-to-cart" onclick="addToCart(${p.id})">В корзину</button></div></div>`).join('')}</div><div class="action-buttons"><button class="nav-btn retake-btn" onclick="retakeTest()">🔄 Пройти заново</button><button class="nav-btn" onclick="location.href='catalog.php'">📚 Каталог</button></div></div>`;
}
function retakeTest(){userAnswers=[];currentQuestion=0;renderTest();window.scrollTo({top:document.querySelector('.test-main').offsetTop-50,behavior:'smooth'});}
document.addEventListener('DOMContentLoaded',initTest);
window.selectAnswer=selectAnswer;window.nextQuestion=nextQuestion;window.prevQuestion=prevQuestion;window.retakeTest=retakeTest;
</script>

<?php require_once 'includes/footer.php'; ?>