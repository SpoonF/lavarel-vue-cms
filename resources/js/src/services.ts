export function getRangeForDiapason(
        length: number, 
        currentNumber: number, 
        minLimit: number, 
        maxLimit: number 
    ) {
    let start = currentNumber - Math.floor(length / 2); 
    let end = currentNumber + Math.floor(length / 2); 
    
    if(length < maxLimit) {
        if(start < minLimit) {
            start = minLimit;
            end = start + length;
        }
        if(end > maxLimit) {
            end = maxLimit;
            start = end - length;
        }
    }else {
        start = minLimit;
        end = maxLimit;
    }
    

    return {
        * [Symbol.iterator]() {
            for (let value = start; value <= end; value++) {
                yield value;
            }
        }
    };
}