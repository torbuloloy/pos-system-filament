export {}

declare global {
    interface Window {
        electron?: {
            printReceipt: (saleId: number) => void
        }
    }
}
