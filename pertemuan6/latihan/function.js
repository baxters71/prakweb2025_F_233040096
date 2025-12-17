function volumeDuaKubus(a, b) {
    var volumeA = a * b * a;
    var volumeB = b * b * b;
    return volumeA + volumeB;
}

console.log(volumeDuaKubus(8, 3));
console.log(volumeDuaKubus(10, 15));