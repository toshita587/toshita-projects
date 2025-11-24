from tkinter import *
import random
import os
from tkinter import messagebox

root = Tk()
root.title("Billing Software")
root.geometry("1350x500")
root.config(bg="lightyellow")
#variables
sanitizer = IntVar()
mask = IntVar()
hand_gloves = IntVar()
syrup = IntVar()
cream = IntVar()
thermal_gun = IntVar()
 #grocery   
rice = IntVar()
food_oil = IntVar()
wheat = IntVar()
spices = IntVar()
flour = IntVar()
maggi = IntVar()
#drinks 
sprite = IntVar()
mineral = IntVar()
juice = IntVar()
coke = IntVar()
lassi = IntVar()
mountain_duo = IntVar()
#price
medical_price = StringVar()
grocery_price = StringVar()
cold_drinks_price = StringVar()
#customer details
c_name = StringVar()
c_phone = StringVar()
bill_no = StringVar()
x = random.randint(1000, 9999)
bill_no.set(str(x))
search_bill = StringVar()
    # Tax
medical_tax = StringVar()
grocery_tax = StringVar()
cold_drinks_tax = StringVar()




def total():
    global total_bill
    handglove_t = hand_gloves.get()*12
    sanitizer_t= sanitizer.get()*2
    mask_t= mask.get()*5
    syrup_t = syrup.get()*30
    cream_t = cream.get()*5
    thermal_t= thermal_gun.get()*15
    
    total_medical_price = float(handglove_t+sanitizer_t+mask_t+syrup_t+cream_t+thermal_t)
    medical_price.set("Rs. "+str(total_medical_price))
    c_tax = round((total_medical_price*0.05), 2)
    medical_tax.set("Rs. "+str(c_tax))
    
    rice_t = rice.get()*10
    oil_t = food_oil.get()*10
    wheat_t = wheat.get()*10
    spice_t = spices.get()*6
    flour_t = flour.get()*8
    maggi_t = maggi.get()*5
    total_grocery_price = float(rice_t+oil_t+wheat_t+spice_t+flour_t+maggi_t)

    grocery_price.set("Rs. " + str(total_grocery_price))
    g_tax = round((total_grocery_price*0.05), 2)
    grocery_tax.set("Rs. " + str(g_tax))

    sprite_t = sprite.get()*10
    water_t = mineral.get()*10
    juice_t = juice.get()*10
    coke_t = coke.get()*10
    lassi_t = lassi.get()*10
    duo_t = mountain_duo.get()*10
    total_cold_drinks_price = float(sprite_t+water_t+juice_t+coke_t+lassi_t+duo_t)

    cold_drinks_price.set("Rs. "+str(total_cold_drinks_price))
    c_d_tax = round((total_cold_drinks_price * 0.1), 2)
    cold_drinks_tax.set("Rs. "+str(c_d_tax))

    total_bill = float(total_medical_price+total_grocery_price+total_cold_drinks_price+c_tax+g_tax+c_d_tax)
    

def generate_bill():
    total()
    if c_name.get() == "" or c_phone.get() == "":
        messagebox.showerror("Error", "Customer details are required")
        return
    if (sanitizer.get() == 0 and mask.get() == 0 and hand_gloves.get() == 0 and syrup.get() == 0 and
        cream.get() == 0 and thermal_gun.get() == 0 and rice.get() == 0 and food_oil.get() == 0 and
        wheat.get() == 0 and spices.get() == 0 and flour.get() == 0 and maggi.get() == 0 and
        sprite.get() == 0 and mineral.get() == 0 and juice.get() == 0 and coke.get() == 0 and
        lassi.get() == 0 and mountain_duo.get() == 0):
            messagebox.showerror("Error", "No products selected")
    txtarea.delete(1.0, END)
    txtarea.insert(END, f"\tWelcome to Mini Store\n")
    txtarea.insert(END, f"Bill No: {bill_no.get()}\n")
    txtarea.insert(END, f"Customer Name: {c_name.get()}\n")
    txtarea.insert(END, f"Phone No: {c_phone.get()}\n")
    txtarea.insert(END, f"=================================\n")
    txtarea.insert(END, f"Total Amount: Rs. {total_bill}\n")

    txtarea.insert(END, f"\n=================================\n")
    save_bill()
    

def save_bill():
    op = messagebox.askyesno("Save Bill", "Do you want to save the bill?")
    if op > 0:
        bill_data = txtarea.get('1.0', END)
        
        directory="d:/pyproject/bills/"

        if not os.path.exists(directory):
            os.makedirs(directory)
            print("Created bills folder.")

        filepath = directory + str(bill_no.get()) + ".txt"
        with open(filepath, "w") as f1:
            f1.write(bill_data)

        print("Bill saved at:", filepath)
        messagebox.showinfo("Saved", f"Bill no:{bill_no.get()} Saved Successfully")
    else:
        return

def find_bill():
    directory="d:/pyproject/bills/"
    found = False
    try:
        for file in os.listdir(directory):
            if file.split(".")[0] == search_bill.get():
                with open(os.path.join(directory, file), "r") as f:
                    txtarea.delete(1.0, END)
                    txtarea.insert(END, f.read())
                found = True
                break
        if not found:
            messagebox.showerror("Error", "Bill not found")
    except FileNotFoundError:
        messagebox.showerror("Error", "No saved bills folder found")
        
def clear_data():
        op = messagebox.askyesno("Clear", "Do you really want to Clear?")
        if op > 0:
            sanitizer.set(0)
            mask.set(0)
            hand_gloves.set(0)
            syrup.set(0)
            cream.set(0)
            thermal_gun.set(0)
    
            rice.set(0)
            food_oil.set(0)
            wheat.set(0)
            spices.set(0)
            flour.set(0)
            maggi.set(0)
    
            sprite.set(0)
            mineral.set(0)
            juice.set(0)
            coke.set(0)
            lassi.set(0)
            mountain_duo.set(0)
    
            medical_price.set("")
            grocery_price.set("")
            cold_drinks_price.set("")

            medical_tax.set("")
            grocery_tax.set("")
            cold_drinks_tax.set("")

            c_name.set("")
            c_phone.set("")

            bill_no.set("")
            x = random.randint(1000, 9999)
            bill_no.set(str(x))

            search_bill.set("")
        
def exit_app():
        op = messagebox.askyesno("Exit", "Do you really want to exit?")
        if op > 0:
            root.destroy()


    

#frame1
F1 = LabelFrame(root, text="Customer Details", font=('times new roman', 15, 'bold'), bd=5, fg="Black", bg="pink")
F1.place(x=0, y=80, relwidth=1)

cname_lbl = Label(F1, text="Customer Name:",  font=('times new roman', 15, 'bold'),bg="pink")
cname_lbl.grid(row=0, column=0, padx=20, pady=5)
cname_txt = Entry(F1, width=15, textvariable=c_name, font='arial 15', bd=5, )
cname_txt.grid(row=0, column=1, pady=5, padx=10)

cphone_lbl = Label(F1, text="Customer Phone:",  font=('times new roman', 15, 'bold'),bg="pink")
cphone_lbl.grid(row=0, column=2, padx=20, pady=5)
cphone_txt = Entry(F1, width=15, textvariable=c_phone, font='arial 15', bd=5, )
cphone_txt.grid(row=0, column=3, pady=5, padx=10)

c_bill_lbl = Label(F1, text="Bill Number:",  font=('times new roman', 15, 'bold'),bg="pink")
c_bill_lbl.grid(row=0, column=4, padx=20, pady=5)
c_bill_txt = Entry(F1, width=15, textvariable=search_bill, font='arial 15', bd=5, )
c_bill_txt.grid(row=0, column=5, pady=5, padx=10)

bil_btn = Button(F1, text="Search", command=find_bill, width=10, bd=5, font=('arial', 12, 'bold') )
bil_btn.grid(row=0, column=6, pady=5, padx=10)

#frame2

F2 = LabelFrame(root, text="Medical Purpose", font=('times new roman', 15, 'bold'), bd=5, fg="Black", bg="pink")
F2.place(x=5, y=180, width=325, height=380)

sanitizer_lbl = Label(F2, text="Sanitizer", font=("Arial", 14, "bold"), bg="pink", fg="black")
sanitizer_lbl.grid(row=0, column=0, padx=10, pady=10, sticky='W')
sanitizer_txt = Entry(F2, width=10, textvariable=sanitizer, font=("Arial", 14, "bold"), bd=5, )
sanitizer_txt.grid(row=0, column=1, padx=10, pady=10)

mask_lbl = Label(F2, text="Mask", font=("Arial", 14, "bold"), bg="pink", fg="black")
mask_lbl.grid(row=1, column=0, padx=10, pady=10, sticky='W')
mask_txt = Entry(F2, width=10, textvariable=mask, font=("Arial", 14, "bold"), bd=5, )
mask_txt.grid(row=1, column=1, padx=10, pady=10)

hand_gloves_lbl = Label(F2, text="Hand Gloves", font=("Arial", 14, "bold"), bg="pink", fg="black")
hand_gloves_lbl.grid(row=2, column=0, padx=10, pady=10, sticky='W')
hand_gloves_txt = Entry(F2, width=10, textvariable=hand_gloves, font=("Arial", 14, "bold"), bd=5, relief =GROOVE)
hand_gloves_txt.grid(row=2, column=1, padx=10, pady=10)

syrup_lbl = Label(F2, text="Syrup", font=("Arial", 14, "bold"), bg="pink", fg="black")
syrup_lbl.grid(row=3, column=0, padx=10, pady=10, sticky='W')
syrup_txt = Entry(F2, width=10, textvariable=syrup, font=("Arial", 14, "bold"), bd=5, )
syrup_txt.grid(row=3, column=1, padx=10, pady=10)

cream_lbl = Label(F2, text="Cream", font=("Arial", 14, "bold"), bg = "pink", fg = "black")
cream_lbl.grid(row=4, column=0, padx=10, pady=10, sticky='W')
cream_txt = Entry(F2, width=10, textvariable=cream, font=("Arial", 14, "bold"), bd=5, )
cream_txt.grid(row=4, column=1, padx=10, pady=10)

thermal_gun_lbl = Label(F2, text="Thermal Gun", font=("Arial", 14, "bold"), bg="pink", fg="black")
thermal_gun_lbl.grid(row=5, column=0, padx=10, pady=10, sticky='W')
thermal_gun_txt = Entry(F2, width=10, textvariable=thermal_gun, font=("Arial", 14, "bold"), bd=5, )
thermal_gun_txt.grid(row=5, column=1, padx=10, pady=10)

#frame3
F3 = LabelFrame(root, text="Grocery Items", font=('times new roman', 15, 'bold'), bd=5, fg="Black", bg="pink")
F3.place(x=340, y=180, width=325, height=380)

rice_lbl = Label(F3, text="Rice", font=("Arial", 14, "bold"), bg="pink", fg="black")
rice_lbl.grid(row=0, column=0, padx=10, pady=10, sticky='W')
rice_txt = Entry(F3, width=10, textvariable=rice, font=("Arial", 14, "bold"), bd=5, )
rice_txt.grid(row=0, column=1, padx=10, pady=10)

food_oil_lbl = Label(F3, text="Food Oil", font=("Arial", 14, "bold"), bg="pink", fg="black")
food_oil_lbl.grid(row=1, column=0, padx=10, pady=10, sticky='W')
food_oil_txt = Entry(F3, width=10, textvariable=food_oil, font=("Arial", 14, "bold"), bd=5, )
food_oil_txt.grid(row=1, column=1, padx=10, pady=10)

wheat_lbl = Label(F3, text="Wheat", font=("Arial", 14, "bold"), bg="pink", fg="black")
wheat_lbl.grid(row=2, column=0, padx=10, pady=10, sticky='W')
wheat_txt = Entry(F3, width=10, textvariable=wheat, font=("Arial", 14, "bold"), bd=5, )
wheat_txt.grid(row=2, column=1, padx=10, pady=10)

spices_lbl = Label(F3, text="Spices", font=("Arial", 14, "bold"), bg="pink", fg="black")
spices_lbl.grid(row=3, column=0, padx=10, pady=10, sticky='W')
spices_txt = Entry(F3, width=10, textvariable=spices, font=("Arial", 14, "bold"), bd=5, )
spices_txt.grid(row=3, column=1, padx=10, pady=10)

flour_lbl = Label(F3, text="Flour", font=("Arial", 14, "bold"), bg="pink", fg="black")
flour_lbl.grid(row=4, column=0, padx=10, pady=10, sticky='W')
flour_txt = Entry(F3, width=10, textvariable=flour, font=("Arial", 14, "bold"), bd=5, )
flour_txt.grid(row=4, column=1, padx=10, pady=10)

maggi_lbl = Label(F3, text="Maggi", font=("Arial", 14, "bold"), bg="pink", fg="black")
maggi_lbl.grid(row=5, column=0, padx=10, pady=10, sticky='W')
maggi_txt = Entry(F3, width=10, textvariable=maggi, font=("Arial", 14, "bold"), bd=5, )
maggi_txt.grid(row=5, column=1, padx=10, pady=10)

#frame4
F4 = LabelFrame(root, text="Cold Drinks", font=('times new roman', 15, 'bold'), bd=5, fg="Black", bg="pink")
F4.place(x=650, y=180, width=325, height=380)

sprite_lbl = Label(F4, text="Sprite", font=("Arial", 14, "bold"), bg="pink", fg="black")
sprite_lbl.grid(row=0, column=0, padx=10, pady=10, sticky='W')
sprite_txt = Entry(F4, width=10, textvariable=sprite, font=("Arial", 14, "bold"), bd=5, )
sprite_txt.grid(row=0, column=1, padx=10, pady=10)

mineral_lbl = Label(F4, text="Mineral Water", font=("Arial", 14, "bold"), bg="pink", fg="black")
mineral_lbl.grid(row=1, column=0, padx=10, pady=10, sticky='W')
mineral_txt = Entry(F4, width=10, textvariable=mineral, font=("Arial", 14, "bold"), bd=5, )
mineral_txt.grid(row=1, column=1, padx=10, pady=10)

juice_lbl = Label(F4, text="Juice", font=("Arial", 14, "bold"), bg="pink", fg="black")
juice_lbl.grid(row=2, column=0, padx=10, pady=10, sticky='W')
juice_txt = Entry(F4, width=10, textvariable=juice, font=("Arial", 14, "bold"), bd=5, )
juice_txt.grid(row=2, column=1, padx=10, pady=10)

coke_lbl = Label(F4, text="Coke", font=("Arial", 14, "bold"), bg="pink", fg="black")
coke_lbl.grid(row=3, column=0, padx=10, pady=10, sticky='W')
coke_txt = Entry(F4, width=10, textvariable=coke, font=("Arial", 14, "bold"), bd=5, )
coke_txt.grid(row=3, column=1, padx=10, pady=10)

lassi_lbl = Label(F4, text="Lassi", font=("Arial", 14, "bold"), bg="pink", fg="black")
lassi_lbl.grid(row=4, column=0, padx=10, pady=10, sticky='W')
lassi_txt = Entry(F4, width=10, textvariable=lassi, font=("Arial", 14, "bold"), bd=5, )
lassi_txt.grid(row=4, column=1, padx=10, pady=10)

mountain_duo_lbl = Label(F4, text="Mountain Duo", font=("Arial", 14, "bold"), bg="pink", fg="black")
mountain_duo_lbl.grid(row=5, column=0, padx=10, pady=10, sticky='W')
mountain_duo_txt = Entry(F4, width=10, textvariable=mountain_duo, font=("Arial", 14, "bold"), bd=5, )
mountain_duo_txt.grid(row=5, column=1, padx=10, pady=10)

#billarea
F5 = Frame(root, bd=5, relief=GROOVE)
F5.place(x=980, y=180, width=360, height=380)

bill_title = Label(F5, text="Bill Area", font=("Arial", 15, "bold"), bd=7, relief=GROOVE)
bill_title.pack(fill=X)

scroll_y = Scrollbar(F5, orient=VERTICAL)
txtarea = Text(F5, yscrollcommand=scroll_y.set)
scroll_y.pack(side=RIGHT, fill=Y)
scroll_y.config(command=txtarea.yview)
txtarea.pack(fill=BOTH, expand=1)


F6 = LabelFrame(root, text="Bill Area", font=('times new roman', 14, 'bold'), bd=5, fg="Black",bg="pink")
F6.place(x=0, y=560, relwidth=1, height=140)

m1_lbl = Label(F6, text="Total Medical Price", font=('times new roman', 14, 'bold'), bg="pink", fg="black")
m1_lbl.grid(row=0, column=0, padx=20, pady=1, sticky='W')
m1_txt = Entry(F6, width=18, textvariable=medical_price, font='arial 10 bold', bd=5, )
m1_txt.grid(row=0, column=1, padx=18, pady=1)

m2_lbl = Label(F6, text="Total Grocery Price", font=('times new roman', 14, 'bold'), bg="pink", fg="black")
m2_lbl.grid(row=1, column=0, padx=20, pady=1, sticky='W')
m2_txt = Entry(F6, width=18, textvariable=grocery_price, font='arial 10 bold', bd=5, )
m2_txt.grid(row=1, column=1, padx=18, pady=1)

m3_lbl = Label(F6, text="Total Cold Drinks Price", font=('times new roman', 14, 'bold'), bg="pink", fg="black")
m3_lbl.grid(row=2, column=0, padx=20, pady=1, sticky='W')
m3_txt = Entry(F6, width=18, textvariable=cold_drinks_price, font='arial 10 bold', bd=5, )
m3_txt.grid(row=2, column=1, padx=18, pady=1)

m4_lbl = Label(F6, text="Medical Tax", font=('times new roman', 14, 'bold'), bg="pink", fg="black")
m4_lbl.grid(row=0, column=2, padx=20, pady=1, sticky='W')
m4_txt = Entry(F6, width=18, textvariable=medical_tax, font='arial 10 bold', bd=5, )
m4_txt.grid(row=0, column=3, padx=18, pady=1)

m5_lbl = Label(F6, text="Grocery Tax", font=('times new roman', 14, 'bold'), bg="pink", fg="black")
m5_lbl.grid(row=1, column=2, padx=20, pady=1, sticky='W')
m5_txt = Entry(F6, width=18, textvariable=grocery_tax, font='arial 10 bold', bd=5, )
m5_txt.grid(row=1, column=3, padx=18, pady=1)

m6_lbl = Label(F6, text="Cold Drinks Tax", font=('times new roman', 14, 'bold'), bg="pink", fg="black")
m6_lbl.grid(row=2, column=2, padx=20, pady=1, sticky='W')
m6_txt = Entry(F6, width=18, textvariable=cold_drinks_tax, font='arial 10 bold', bd=5, )
m6_txt.grid(row=2, column=3, padx=18, pady=1)

# =======Buttons-======================================
btn_f = Frame(F6, bd=5, )
btn_f.place(x=900, width=580, height=105)

total_btn = Button(btn_f,  text="Total",command=total, bg="#535C68", bd=2, fg="white", pady=15, width=12, font='arial 13 bold')
total_btn.grid(row=0, column=0, padx=5, pady=5)

generateBill_btn = Button(btn_f, command=generate_bill, text="Generate Bill", bd=2, bg="#535C68", fg="white", pady=12, width=12, font='arial 13 bold')
generateBill_btn.grid(row=0, column=1, padx=5, pady=5)

clear_btn = Button(btn_f, text="Clear",command=clear_data, bg="#535C68", bd=2, fg="white", pady=15, width=12, font='arial 13 bold')
clear_btn.grid(row=0, column=2, padx=5, pady=5)

exit_btn = Button(btn_f,  text="Exit",command=exit_app, bd=2, bg="#535C68", fg="white", pady=15, width=12, font='arial 13 bold')
exit_btn.grid(row=0, column=3, padx=5, pady=5)





root.mainloop()