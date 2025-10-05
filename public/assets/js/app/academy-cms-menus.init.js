/*
Template Name: Arise Digital App
Author: Arise
Website: https://Arise.com/
Contact: Arise@gmail.com
File: Academy cms menu init js
*/

document.addEventListener('DOMContentLoaded', function () {
    let menusChoice = document.getElementById('menus-choice');
    if (menusChoice) {
        const menusChoice = new Choices('#menus-choice', {
            placeholderValue: 'Select Menu',
            searchPlaceholderValue: 'Search...',
            removeItemButton: true,
            itemSelectText: 'Press to select',
        });
    }
});